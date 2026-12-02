<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Contracts\SesiBillingRepositoryInterface;
use App\Domain\Billing\ItemTambahanBilling;
use App\Enums\StatusSesiEnum;
use App\Models\ItemTambahanModel;
use App\Models\SesiBilling;
use Illuminate\Support\Collection;

/**
 * Implementasi In-Memory Repository untuk pengujian Unit Test Sesi Billing tanpa database.
 */
final class InMemorySesiBillingRepository implements SesiBillingRepositoryInterface
{
    /** @var array<string, SesiBilling> */
    private array $storage = [];

    private int $autoIncrement = 1;

    public function semuaSesi(?StatusSesiEnum $status = null): Collection
    {
        $items = array_values($this->storage);

        if ($status !== null) {
            $items = array_filter(
                $items,
                static fn (SesiBilling $sesi): bool => $sesi->status === $status
            );
        }

        return new Collection(array_values($items));
    }

    public function cariBerdasarkanKodeSesi(string $kodeSesi): ?SesiBilling
    {
        return $this->storage[strtoupper($kodeSesi)] ?? null;
    }

    public function cariSesiAktifPadaMeja(string $kodeMeja): ?SesiBilling
    {
        $kode = strtoupper($kodeMeja);

        foreach ($this->storage as $sesi) {
            if ($sesi->status === StatusSesiEnum::AKTIF && $sesi->meja?->kode_meja === $kode) {
                return $sesi;
            }
        }

        return null;
    }

    public function buatSesiBaru(array $data): SesiBilling
    {
        $kodeSesi = strtoupper((string) $data['kode_sesi']);

        $sesi = new SesiBilling();
        $sesi->id = $this->autoIncrement++;
        $sesi->kode_sesi = $kodeSesi;
        $sesi->meja_billiard_id = (int) ($data['meja_billiard_id'] ?? 1);
        $sesi->nama_pelanggan = (string) $data['nama_pelanggan'];
        $sesi->no_hp = $data['no_hp'] ?? null;
        $sesi->is_member = (bool) ($data['is_member'] ?? false);
        $sesi->mode_tarif = (string) ($data['mode_tarif'] ?? 'hourly');
        $sesi->durasi_menit = (int) $data['durasi_menit'];
        $sesi->waktu_mulai = $data['waktu_mulai'] ?? now();
        $sesi->waktu_selesai = $data['waktu_selesai'] ?? null;
        $sesi->status = $data['status'] instanceof StatusSesiEnum
            ? $data['status']
            : StatusSesiEnum::from((string) ($data['status'] ?? 'aktif'));
        $sesi->total_sewa_meja = (int) ($data['total_sewa_meja'] ?? 0);
        $sesi->total_item_tambahan = (int) ($data['total_item_tambahan'] ?? 0);
        $sesi->diskon_total = (int) ($data['diskon_total'] ?? 0);
        $sesi->pajak_hiburan = (int) ($data['pajak_hiburan'] ?? 0);
        $sesi->grand_total = (int) ($data['grand_total'] ?? 0);
        $sesi->jumlah_bayar = (int) ($data['jumlah_bayar'] ?? 0);
        $sesi->kembalian = (int) ($data['kembalian'] ?? 0);

        if (isset($data['meja'])) {
            $sesi->setRelation('meja', $data['meja']);
        }
        $sesi->setRelation('items', new Collection());

        $this->storage[$kodeSesi] = $sesi;

        return $sesi;
    }

    public function tambahItemKeSesi(SesiBilling $sesi, ItemTambahanBilling $item): SesiBilling
    {
        $itemModel = new ItemTambahanModel();
        $itemModel->sesi_billing_id = $sesi->id;
        $itemModel->nama_item = $item->getNamaItem();
        $itemModel->kategori = $item->getKategori();
        $itemModel->harga_satuan = $item->getHargaSatuan();
        $itemModel->jumlah = $item->getJumlah();
        $itemModel->subtotal = $item->hitungSubtotal();

        /** @var Collection<int, ItemTambahanModel> $items */
        $items = $sesi->getRelation('items');
        $items->push($itemModel);

        $sesi->total_item_tambahan = (int) $items->sum('subtotal');

        return $sesi;
    }

    public function selesaikanSesi(SesiBilling $sesi, array $dataCheckout): SesiBilling
    {
        foreach ($dataCheckout as $key => $value) {
            $sesi->{$key} = $value;
        }

        return $sesi;
    }
}
