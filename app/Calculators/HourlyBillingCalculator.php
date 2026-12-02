<?php

declare(strict_types=1);

namespace App\Calculators;

use App\Contracts\BillingCalculatorInterface;
use App\Domain\Tarif\AbstractTarifMeja;

final class HourlyBillingCalculator implements BillingCalculatorInterface
{
    private const PAJAK_HIBURAN_PERSEN = 10.0;

    public function hitungTagihan(
        AbstractTarifMeja $strategiTarif,
        int $durasiMenit,
        int $totalItemTambahan,
        bool $isMember
    ): array {
        $rincianSewa = $strategiTarif->hitungTotalTarifSewa($durasiMenit, $isMember);
        $totalSewaMeja = (int) $rincianSewa['total_sewa_meja'];

        $subtotal = $totalSewaMeja + $totalItemTambahan;
        $pajak = (int) round($subtotal * (self::PAJAK_HIBURAN_PERSEN / 100));
        $grandTotal = $subtotal + $pajak;

        return [
            'metode_perhitungan' => $this->getNamaMetodePerhitungan(),
            'paket_tarif' => $rincianSewa['paket_tarif'],
            'tipe_meja' => $rincianSewa['tipe_meja'],
            'durasi_menit' => $durasiMenit,
            'is_member' => $isMember,
            'tarif_dasar' => $rincianSewa['tarif_dasar'],
            'biaya_tambahan_meja' => $rincianSewa['biaya_tambahan'],
            'diskon_member' => $rincianSewa['diskon_member'],
            'diskon_paket' => 0,
            'total_sewa_meja' => $totalSewaMeja,
            'total_item_tambahan' => $totalItemTambahan,
            'subtotal' => $subtotal,
            'pajak_hiburan' => $pajak,
            'grand_total' => $grandTotal,
        ];
    }

    public function getNamaMetodePerhitungan(): string
    {
        return 'Hourly Billing Calculator (Per Jam Reguler + Pajak 10%)';
    }
}
