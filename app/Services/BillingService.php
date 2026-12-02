<?php

declare(strict_types=1);

namespace App\Services;

use App\Calculators\HourlyBillingCalculator;
use App\Calculators\PackageBillingCalculator;
use App\Contracts\BillingCalculatorInterface;
use App\Contracts\MejaBilliardRepositoryInterface;
use App\Contracts\SesiBillingRepositoryInterface;
use App\Domain\Billing\SesiBillingEntity;
use App\Enums\StatusMejaEnum;
use App\Enums\StatusSesiEnum;
use App\Exceptions\DurasiBillingTidakValidException;
use App\Exceptions\MejaTidakTersediaException;
use App\Exceptions\PembayaranKurangException;
use App\Exceptions\SesiBillingSudahSelesaiException;
use App\Models\MejaBilliard;
use App\Models\SesiBilling;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Collection;

final class BillingService
{
    public function __construct(
        private readonly MejaBilliardRepositoryInterface $mejaRepository,
        private readonly SesiBillingRepositoryInterface $sesiRepository,
        private readonly BillingCalculatorInterface $defaultCalculator
    ) {}

    /**
     * @return Collection<int, array<string, mixed>>
     */
    public function daftarSemuaSesi(?string $filterStatus = null): Collection
    {
        $statusEnum = $filterStatus !== null ? StatusSesiEnum::from($filterStatus) : null;

        return $this->sesiRepository
            ->semuaSesi($statusEnum)
            ->map(fn (SesiBilling $sesi): array => $this->formatSesi($sesi));
    }

    /**
     * @return array<string, mixed>
     */
    public function detailSesi(string $kodeSesi): array
    {
        $sesi = $this->ambilSesiAtauGagal($kodeSesi);

        return $this->formatSesi($sesi);
    }

    /**
     * Memulai sesi billing baru pada meja tertentu.
     *
     * @param array<string, mixed> $payload
     * @return array<string, mixed>
     */
    public function mulaiSesi(array $payload): array
    {
        $kodeMeja = strtoupper((string) $payload['kode_meja']);
        $durasiMenit = (int) $payload['durasi_menit'];
        $isMember = (bool) ($payload['is_member'] ?? false);
        $modeTarif = (string) ($payload['mode_tarif'] ?? 'hourly');

        $meja = $this->mejaRepository->cariBerdasarkanKode($kodeMeja);
        if ($meja === null) {
            throw (new ModelNotFoundException())->setModel(MejaBilliard::class, [$kodeMeja]);
        }

        // Validasi perilaku enum TipeMejaEnum::minimalMenit()
        $minimalMenit = $meja->tipe_meja->minimalMenit();
        if ($durasiMenit < $minimalMenit) {
            throw new DurasiBillingTidakValidException(
                durasiDiminta: $durasiMenit,
                minimalDurasi: $minimalMenit,
                tipeMeja: $meja->tipe_meja->value
            );
        }

        // Validasi perilaku enum StatusMejaEnum::bisaDipakai()
        if (!$meja->status->bisaDipakai()) {
            $sesiAktif = $this->sesiRepository->cariSesiAktifPadaMeja($kodeMeja);
            $estimasi = $sesiAktif?->waktu_mulai?->copy()->addMinutes($sesiAktif->durasi_menit)->format('Y-m-d H:i:s')
                ?? now()->addHour()->format('Y-m-d H:i:s');

            throw new MejaTidakTersediaException(
                kodeMeja: $meja->kode_meja,
                statusSaatIni: $meja->status->value,
                waktuTersediaBerikutnya: $estimasi
            );
        }

        $strategiTarif = $meja->tipe_meja->buatStrategiTarif();
        $calculator = $this->pilihCalculator($modeTarif);
        $estimasiTagihan = $calculator->hitungTagihan($strategiTarif, $durasiMenit, 0, $isMember);

        $kodeSesi = 'SESI-' . now()->format('Ymd') . '-' . strtoupper(substr(uniqid('', true), -4));

        $sesi = $this->sesiRepository->buatSesiBaru([
            'kode_sesi' => $kodeSesi,
            'meja_billiard_id' => $meja->id,
            'meja' => $meja,
            'nama_pelanggan' => (string) $payload['nama_pelanggan'],
            'no_hp' => $payload['no_hp'] ?? null,
            'is_member' => $isMember,
            'mode_tarif' => $modeTarif,
            'durasi_menit' => $durasiMenit,
            'waktu_mulai' => now(),
            'status' => StatusSesiEnum::AKTIF,
            'total_sewa_meja' => (int) $estimasiTagihan['total_sewa_meja'],
            'total_item_tambahan' => 0,
            'diskon_total' => (int) $estimasiTagihan['diskon_member'] + (int) $estimasiTagihan['diskon_paket'],
            'pajak_hiburan' => (int) $estimasiTagihan['pajak_hiburan'],
            'grand_total' => (int) $estimasiTagihan['grand_total'],
        ]);

        $this->mejaRepository->perbaruiStatus($meja->kode_meja, StatusMejaEnum::DIGUNAKAN);

        return $this->formatSesi($sesi);
    }

    /**
     * Menambahkan item tambahan ke dalam sesi billing aktif menggunakan komposisi SesiBillingEntity.
     *
     * @param array<string, mixed> $payload
     * @return array<string, mixed>
     */
    public function tambahItemTambahan(string $kodeSesi, array $payload): array
    {
        $sesi = $this->ambilSesiAtauGagal($kodeSesi);

        if ($sesi->status->isSelesai()) {
            throw new SesiBillingSudahSelesaiException(
                kodeSesi: $sesi->kode_sesi,
                statusSesi: $sesi->status->value,
                waktuSelesai: $sesi->waktu_selesai?->format('Y-m-d H:i:s') ?? now()->format('Y-m-d H:i:s')
            );
        }

        // Bangun Domain Aggregate Entity (Composition)
        $entity = new SesiBillingEntity(
            kodeSesi: $sesi->kode_sesi,
            kodeMeja: $sesi->meja->kode_meja,
            tipeMeja: $sesi->meja->tipe_meja,
            namaPelanggan: $sesi->nama_pelanggan,
            isMember: $sesi->is_member,
            durasiMenit: $sesi->durasi_menit,
            status: $sesi->status
        );

        $itemBaru = $entity->tambahItem(
            namaItem: (string) $payload['nama_item'],
            kategori: (string) ($payload['kategori'] ?? 'aksesoris'),
            hargaSatuan: (int) $payload['harga_satuan'],
            jumlah: (int) $payload['jumlah']
        );

        $sesiTerbaru = $this->sesiRepository->tambahItemKeSesi($sesi, $itemBaru);

        // Hitung ulang estimasi grand_total secara real-time
        $strategiTarif = $sesiTerbaru->meja->tipe_meja->buatStrategiTarif();
        $calculator = $this->pilihCalculator($sesiTerbaru->mode_tarif);
        $rincian = $calculator->hitungTagihan(
            $strategiTarif,
            $sesiTerbaru->durasi_menit,
            $sesiTerbaru->total_item_tambahan,
            $sesiTerbaru->is_member
        );

        $sesiFinal = $this->sesiRepository->selesaikanSesi($sesiTerbaru, [
            'pajak_hiburan' => (int) $rincian['pajak_hiburan'],
            'grand_total' => (int) $rincian['grand_total'],
        ]);

        return $this->formatSesi($sesiFinal);
    }

    /**
     * Menyelesaikan sesi billing, menghitung final bill via BillingCalculatorInterface,
     * memvalidasi pembayaran, dan mengembalikan status meja menjadi TERSEDIA.
     *
     * @return array<string, mixed>
     */
    public function checkoutSesi(string $kodeSesi, int $jumlahBayar, ?string $overrideModeTarif = null): array
    {
        $sesi = $this->ambilSesiAtauGagal($kodeSesi);

        if ($sesi->status->isSelesai()) {
            throw new SesiBillingSudahSelesaiException(
                kodeSesi: $sesi->kode_sesi,
                statusSesi: $sesi->status->value,
                waktuSelesai: $sesi->waktu_selesai?->format('Y-m-d H:i:s') ?? now()->format('Y-m-d H:i:s')
            );
        }

        $modeTarif = $overrideModeTarif ?? $sesi->mode_tarif;
        $strategiTarif = $sesi->meja->tipe_meja->buatStrategiTarif();
        $calculator = $this->pilihCalculator($modeTarif);

        $rincian = $calculator->hitungTagihan(
            $strategiTarif,
            $sesi->durasi_menit,
            $sesi->total_item_tambahan,
            $sesi->is_member
        );

        $grandTotal = (int) $rincian['grand_total'];

        if ($jumlahBayar < $grandTotal) {
            throw new PembayaranKurangException(
                kodeSesi: $sesi->kode_sesi,
                totalTagihan: $grandTotal,
                jumlahBayar: $jumlahBayar
            );
        }

        $kembalian = $jumlahBayar - $grandTotal;

        $sesiSelesai = $this->sesiRepository->selesaikanSesi($sesi, [
            'mode_tarif' => $modeTarif,
            'waktu_selesai' => now(),
            'status' => StatusSesiEnum::SELESAI,
            'total_sewa_meja' => (int) $rincian['total_sewa_meja'],
            'diskon_total' => (int) $rincian['diskon_member'] + (int) $rincian['diskon_paket'],
            'pajak_hiburan' => (int) $rincian['pajak_hiburan'],
            'grand_total' => $grandTotal,
            'jumlah_bayar' => $jumlahBayar,
            'kembalian' => $kembalian,
        ]);

        $this->mejaRepository->perbaruiStatus($sesi->meja->kode_meja, StatusMejaEnum::TERSEDIA);

        return [
            'sesi' => $this->formatSesi($sesiSelesai),
            'rincian_perhitungan' => $rincian,
            'pembayaran' => [
                'grand_total' => $grandTotal,
                'jumlah_bayar' => $jumlahBayar,
                'kembalian' => $kembalian,
            ],
        ];
    }

    /**
     * Ringkasan pendapatan dan okupansi meja untuk dashboard admin.
     *
     * @return array<string, mixed>
     */
    public function ringkasanLaporan(): array
    {
        $semuaMeja = $this->mejaRepository->semuaMeja();
        $semuaSesi = $this->sesiRepository->semuaSesi();

        $sesiSelesai = $semuaSesi->filter(
            static fn (SesiBilling $s): bool => $s->status === StatusSesiEnum::SELESAI
        );
        $sesiAktif = $semuaSesi->filter(
            static fn (SesiBilling $s): bool => $s->status === StatusSesiEnum::AKTIF
        );

        return [
            'statistik_meja' => [
                'total_meja' => $semuaMeja->count(),
                'tersedia' => $semuaMeja->filter(static fn (MejaBilliard $m): bool => $m->status === StatusMejaEnum::TERSEDIA)->count(),
                'digunakan' => $semuaMeja->filter(static fn (MejaBilliard $m): bool => $m->status === StatusMejaEnum::DIGUNAKAN)->count(),
                'booking' => $semuaMeja->filter(static fn (MejaBilliard $m): bool => $m->status === StatusMejaEnum::BOOKING)->count(),
                'maintenance' => $semuaMeja->filter(static fn (MejaBilliard $m): bool => $m->status === StatusMejaEnum::MAINTENANCE)->count(),
            ],
            'statistik_billing' => [
                'total_sesi_aktif' => $sesiAktif->count(),
                'total_sesi_selesai' => $sesiSelesai->count(),
                'total_pendapatan_sewa_meja' => (int) $sesiSelesai->sum('total_sewa_meja'),
                'total_pendapatan_item_tambahan' => (int) $sesiSelesai->sum('total_item_tambahan'),
                'total_pajak_terkumpul' => (int) $sesiSelesai->sum('pajak_hiburan'),
                'total_omzet_bersih' => (int) $sesiSelesai->sum('grand_total'),
            ],
        ];
    }

    private function pilihCalculator(string $modeTarif): BillingCalculatorInterface
    {
        return match (strtolower($modeTarif)) {
            'package', 'paket' => new PackageBillingCalculator(),
            'hourly', 'reguler' => new HourlyBillingCalculator(),
            default => $this->defaultCalculator,
        };
    }

    private function ambilSesiAtauGagal(string $kodeSesi): SesiBilling
    {
        $sesi = $this->sesiRepository->cariBerdasarkanKodeSesi($kodeSesi);

        if ($sesi === null) {
            throw (new ModelNotFoundException())->setModel(SesiBilling::class, [$kodeSesi]);
        }

        return $sesi;
    }

    /**
     * @return array<string, mixed>
     */
    private function formatSesi(SesiBilling $sesi): array
    {
        return [
            'id' => $sesi->id,
            'kode_sesi' => $sesi->kode_sesi,
            'meja' => $sesi->meja ? [
                'kode_meja' => $sesi->meja->kode_meja,
                'nama_meja' => $sesi->meja->nama_meja,
                'tipe_meja' => $sesi->meja->tipe_meja->value,
                'tarif_per_jam' => $sesi->meja->tipe_meja->tarifPerJam(),
            ] : null,
            'nama_pelanggan' => $sesi->nama_pelanggan,
            'no_hp' => $sesi->no_hp,
            'is_member' => $sesi->is_member,
            'mode_tarif' => $sesi->mode_tarif,
            'durasi_menit' => $sesi->durasi_menit,
            'waktu_mulai' => $sesi->waktu_mulai?->format('Y-m-d H:i:s'),
            'waktu_selesai' => $sesi->waktu_selesai?->format('Y-m-d H:i:s'),
            'status' => $sesi->status->value,
            'item_tambahan' => $sesi->items->map(static fn ($item): array => [
                'nama_item' => $item->nama_item,
                'kategori' => $item->kategori,
                'harga_satuan' => $item->harga_satuan,
                'jumlah' => $item->jumlah,
                'subtotal' => $item->subtotal,
            ])->values()->all(),
            'ringkasan_biaya' => [
                'total_sewa_meja' => $sesi->total_sewa_meja,
                'total_item_tambahan' => $sesi->total_item_tambahan,
                'diskon_total' => $sesi->diskon_total,
                'pajak_hiburan' => $sesi->pajak_hiburan,
                'grand_total' => $sesi->grand_total,
                'jumlah_bayar' => $sesi->jumlah_bayar,
                'kembalian' => $sesi->kembalian,
            ],
        ];
    }
}
