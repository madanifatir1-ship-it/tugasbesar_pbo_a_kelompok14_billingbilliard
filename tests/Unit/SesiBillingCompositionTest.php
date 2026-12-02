<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Domain\Billing\ItemTambahanBilling;
use App\Domain\Billing\SesiBillingEntity;
use App\Enums\TipeMejaEnum;
use App\Exceptions\SesiBillingSudahSelesaiException;
use PHPUnit\Framework\TestCase;

final class SesiBillingCompositionTest extends TestCase
{
    public function test_komposisi_sesi_billing_mengelola_siklus_hidup_item_tambahan(): void
    {
        $sesi = new SesiBillingEntity(
            kodeSesi: 'SESI-TEST-01',
            kodeMeja: 'VIP-01',
            tipeMeja: TipeMejaEnum::VIP,
            namaPelanggan: 'Muhammad Faathir Madani',
            isMember: true,
            durasiMenit: 120
        );

        $item1 = $sesi->tambahItem('Sewa Stik Carbon Cue', 'stik_sewa', 25000, 1);
        $item2 = $sesi->tambahItem('Kapur Master Chalk', 'aksesoris', 10000, 2);

        $this->assertInstanceOf(ItemTambahanBilling::class, $item1);
        $this->assertCount(2, $sesi->getItems());
        $this->assertSame(45000, $sesi->hitungTotalItemTambahan());

        $sesi->hapusSemuaItem();
        $this->assertCount(0, $sesi->getItems());
        $this->assertSame(0, $sesi->hitungTotalItemTambahan());
    }

    public function test_sesi_yang_sudah_selesai_menolak_penambahan_item_komposisi(): void
    {
        $sesi = new SesiBillingEntity(
            kodeSesi: 'SESI-TEST-02',
            kodeMeja: 'REG-01',
            tipeMeja: TipeMejaEnum::REGULAR,
            namaPelanggan: 'Farid Zhahir Muttaqin',
            isMember: false,
            durasiMenit: 60
        );

        $sesi->tandaiSelesai();

        $this->expectException(SesiBillingSudahSelesaiException::class);
        $sesi->tambahItem('Sarung Tangan Billiard', 'aksesoris', 15000, 1);
    }
}
