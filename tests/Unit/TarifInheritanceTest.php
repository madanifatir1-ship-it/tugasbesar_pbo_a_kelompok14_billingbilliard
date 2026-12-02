<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Domain\Tarif\AbstractTarifMeja;
use App\Domain\Tarif\TarifMejaRegular;
use App\Domain\Tarif\TarifMejaTournament;
use App\Domain\Tarif\TarifMejaVip;
use PHPUnit\Framework\TestCase;

final class TarifInheritanceTest extends TestCase
{
    public function test_polimorfisme_tarif_meja_regular_tanpa_biaya_tambahan(): void
    {
        $tarif = new TarifMejaRegular();

        $this->assertInstanceOf(AbstractTarifMeja::class, $tarif);

        $hasilNonMember = $tarif->hitungTotalTarifSewa(120, false);
        $this->assertSame(90000, $hasilNonMember['tarif_dasar']);
        $this->assertSame(0, $hasilNonMember['biaya_tambahan']);
        $this->assertSame(0, $hasilNonMember['diskon_member']);
        $this->assertSame(90000, $hasilNonMember['total_sewa_meja']);

        $hasilMember = $tarif->hitungTotalTarifSewa(120, true);
        $this->assertSame(9000, $hasilMember['diskon_member']); // diskon member 10%
        $this->assertSame(81000, $hasilMember['total_sewa_meja']);
    }

    public function test_polimorfisme_tarif_meja_vip_dengan_biaya_private_room_dan_diskon_member(): void
    {
        $tarif = new TarifMejaVip();

        $this->assertInstanceOf(AbstractTarifMeja::class, $tarif);

        // 2 jam VIP: 170.000 + (2 * 15.000) = 200.000; diskon member 15% = 30.000 -> 170.000
        $hasilMember = $tarif->hitungTotalTarifSewa(120, true);
        $this->assertSame(170000, $hasilMember['tarif_dasar']);
        $this->assertSame(30000, $hasilMember['biaya_tambahan']);
        $this->assertSame(30000, $hasilMember['diskon_member']);
        $this->assertSame(170000, $hasilMember['total_sewa_meja']);
    }

    public function test_polimorfisme_tarif_meja_tournament_dengan_biaya_perawatan_kain(): void
    {
        $tarif = new TarifMejaTournament();

        $this->assertInstanceOf(AbstractTarifMeja::class, $tarif);

        // 2 jam Tournament: 220.000 + 20.000 = 240.000; diskon member 20% = 48.000 -> 192.000
        $hasil = $tarif->hitungTotalTarifSewa(120, true);
        $this->assertSame(220000, $hasil['tarif_dasar']);
        $this->assertSame(20000, $hasil['biaya_tambahan']);
        $this->assertSame(48000, $hasil['diskon_member']);
        $this->assertSame(192000, $hasil['total_sewa_meja']);
    }
}
