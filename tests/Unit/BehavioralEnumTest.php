<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Enums\StatusMejaEnum;
use App\Enums\StatusSesiEnum;
use App\Enums\TipeMejaEnum;
use PHPUnit\Framework\TestCase;

final class BehavioralEnumTest extends TestCase
{
    public function test_tipe_meja_enum_menghitung_tarif_dasar_dan_minimal_menit(): void
    {
        $this->assertSame(45000, TipeMejaEnum::REGULAR->tarifPerJam());
        $this->assertSame(60, TipeMejaEnum::REGULAR->minimalMenit());
        $this->assertSame(90000, TipeMejaEnum::REGULAR->hitungTarifDasar(90)); // pembulatan ke atas 2 jam

        $this->assertSame(85000, TipeMejaEnum::VIP->tarifPerJam());
        $this->assertSame(170000, TipeMejaEnum::VIP->hitungTarifDasar(120));

        $this->assertSame(110000, TipeMejaEnum::TOURNAMENT->tarifPerJam());
        $this->assertSame(120, TipeMejaEnum::TOURNAMENT->minimalMenit());
        $this->assertNotEmpty(TipeMejaEnum::TOURNAMENT->fasilitas());
    }

    public function test_status_meja_enum_memvalidasi_ketersediaan_dan_deskripsi(): void
    {
        $this->assertTrue(StatusMejaEnum::TERSEDIA->bisaDipakai());
        $this->assertFalse(StatusMejaEnum::DIGUNAKAN->bisaDipakai());
        $this->assertFalse(StatusMejaEnum::BOOKING->bisaDipakai());
        $this->assertFalse(StatusMejaEnum::MAINTENANCE->bisaDipakai());
        $this->assertStringContainsString('siap digunakan', StatusMejaEnum::TERSEDIA->deskripsi());
    }

    public function test_status_sesi_enum_mengecek_status_selesai_dan_izin_tambah_item(): void
    {
        $this->assertFalse(StatusSesiEnum::AKTIF->isSelesai());
        $this->assertTrue(StatusSesiEnum::AKTIF->bisaDitambahItem());

        $this->assertTrue(StatusSesiEnum::SELESAI->isSelesai());
        $this->assertFalse(StatusSesiEnum::SELESAI->bisaDitambahItem());

        $this->assertTrue(StatusSesiEnum::DIBATALKAN->isSelesai());
    }
}
