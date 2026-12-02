<?php

declare(strict_types=1);

namespace App\Domain\Tarif;

use App\Enums\TipeMejaEnum;

final class TarifMejaTournament extends AbstractTarifMeja
{
    private const BIAYA_PERAWATAN_KAIN_SIMONIS = 20000;

    public function __construct()
    {
        parent::__construct(TipeMejaEnum::TOURNAMENT, 20.0);
    }

    public function hitungBiayaTambahan(int $durasiMenit): int
    {
        // Flat fee perawatan kain turnamen per sesi
        return self::BIAYA_PERAWATAN_KAIN_SIMONIS;
    }

    public function getNamaPaketTarif(): string
    {
        return 'Tarif Meja Tournament WPA Pro (Diskon Member 20%)';
    }
}
