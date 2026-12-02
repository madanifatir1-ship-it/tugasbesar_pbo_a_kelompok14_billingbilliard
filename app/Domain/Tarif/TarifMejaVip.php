<?php

declare(strict_types=1);

namespace App\Domain\Tarif;

use App\Enums\TipeMejaEnum;

final class TarifMejaVip extends AbstractTarifMeja
{
    private const BIAYA_PRIVAT_ROOM_PER_JAM = 15000;

    public function __construct()
    {
        parent::__construct(TipeMejaEnum::VIP, 15.0);
    }

    public function hitungBiayaTambahan(int $durasiMenit): int
    {
        $jamTagih = max(1, (int) ceil($durasiMenit / 60));

        return $jamTagih * self::BIAYA_PRIVAT_ROOM_PER_JAM;
    }

    public function getNamaPaketTarif(): string
    {
        return 'Tarif Meja VIP Private Room (Diskon Member 15%)';
    }
}
