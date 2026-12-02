<?php

declare(strict_types=1);

namespace App\Contracts;

use App\Domain\Tarif\AbstractTarifMeja;

interface BillingCalculatorInterface
{
    /**
     * Menghitung rincian total tagihan billing berdasarkan strategi tarif meja,
     * durasi bermain, total item tambahan, dan status membership.
     *
     * @return array<string, int|float|string|bool>
     */
    public function hitungTagihan(
        AbstractTarifMeja $strategiTarif,
        int $durasiMenit,
        int $totalItemTambahan,
        bool $isMember
    ): array;

    public function getNamaMetodePerhitungan(): string;
}
