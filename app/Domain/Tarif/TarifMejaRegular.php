<?php

declare(strict_types=1);

namespace App\Domain\Tarif;

use App\Enums\TipeMejaEnum;

final class TarifMejaRegular extends AbstractTarifMeja
{
    public function __construct()
    {
        parent::__construct(TipeMejaEnum::REGULAR, 10.0);
    }

    public function hitungBiayaTambahan(int $durasiMenit): int
    {
        // Meja regular bebas biaya layanan tambahan
        return 0;
    }

    public function getNamaPaketTarif(): string
    {
        return 'Tarif Meja Regular Standar (Diskon Member 10%)';
    }
}
