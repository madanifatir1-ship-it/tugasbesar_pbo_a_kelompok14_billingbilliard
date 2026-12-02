<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Calculators\HourlyBillingCalculator;
use App\Enums\StatusMejaEnum;
use App\Enums\TipeMejaEnum;
use App\Exceptions\MejaTidakTersediaException;
use App\Exceptions\PembayaranKurangException;
use App\Repositories\InMemoryMejaRepository;
use App\Repositories\InMemorySesiBillingRepository;
use App\Services\BillingService;
use Tests\TestCase;

final class BillingServiceRepositoryDITest extends TestCase
{
    private InMemoryMejaRepository $mejaRepo;
    private InMemorySesiBillingRepository $sesiRepo;
    private BillingService $billingService;

    protected function setUp(): void
    {
        parent::setUp();

        $this->mejaRepo = new InMemoryMejaRepository();
        $this->sesiRepo = new InMemorySesiBillingRepository();

        // Constructor Dependency Injection menggunakan InMemory Repository
        $this->billingService = new BillingService(
            mejaRepository: $this->mejaRepo,
            sesiRepository: $this->sesiRepo,
            defaultCalculator: new HourlyBillingCalculator()
        );
    }

    public function test_alur_lengkap_mulai_sesi_tambah_item_dan_checkout_via_in_memory_repository(): void
    {
        $this->mejaRepo->simpanMeja([
            'kode_meja' => 'REG-01',
            'nama_meja' => 'Meja Regular 01',
            'tipe_meja' => TipeMejaEnum::REGULAR,
            'status' => StatusMejaEnum::TERSEDIA,
        ]);

        $sesi = $this->billingService->mulaiSesi([
            'kode_meja' => 'REG-01',
            'nama_pelanggan' => 'Faathir Madani',
            'is_member' => false,
            'mode_tarif' => 'hourly',
            'durasi_menit' => 60,
        ]);

        $this->assertSame(StatusMejaEnum::DIGUNAKAN, $this->mejaRepo->cariBerdasarkanKode('REG-01')?->status);

        $kodeSesi = (string) $sesi['kode_sesi'];
        $this->billingService->tambahItemTambahan($kodeSesi, [
            'nama_item' => 'Kapur Master Chalk',
            'kategori' => 'aksesoris',
            'harga_satuan' => 5000,
            'jumlah' => 1,
        ]);

        // Sewa 45.000 + item 5.000 = 50.000 + pajak 10% (5.000) = 55.000
        $checkout = $this->billingService->checkoutSesi($kodeSesi, 100000);

        $this->assertSame(55000, $checkout['pembayaran']['grand_total']);
        $this->assertSame(45000, $checkout['pembayaran']['kembalian']);
        $this->assertSame(StatusMejaEnum::TERSEDIA, $this->mejaRepo->cariBerdasarkanKode('REG-01')?->status);
    }

    public function test_melempar_exception_jika_meja_sedang_digunakan(): void
    {
        $this->mejaRepo->simpanMeja([
            'kode_meja' => 'VIP-01',
            'nama_meja' => 'VIP Room 01',
            'tipe_meja' => TipeMejaEnum::VIP,
            'status' => StatusMejaEnum::DIGUNAKAN,
        ]);

        $this->expectException(MejaTidakTersediaException::class);

        $this->billingService->mulaiSesi([
            'kode_meja' => 'VIP-01',
            'nama_pelanggan' => 'Farid Zhahir',
            'durasi_menit' => 60,
        ]);
    }

    public function test_melempar_exception_jika_nominal_checkout_kurang(): void
    {
        $this->mejaRepo->simpanMeja([
            'kode_meja' => 'REG-02',
            'nama_meja' => 'Meja Regular 02',
            'tipe_meja' => TipeMejaEnum::REGULAR,
            'status' => StatusMejaEnum::TERSEDIA,
        ]);

        $sesi = $this->billingService->mulaiSesi([
            'kode_meja' => 'REG-02',
            'nama_pelanggan' => 'Pelanggan Uji',
            'durasi_menit' => 60,
        ]);

        $this->expectException(PembayaranKurangException::class);
        $this->billingService->checkoutSesi((string) $sesi['kode_sesi'], 10000);
    }
}
