<?php

declare(strict_types=1);

namespace App\Calculators;

use App\Contracts\BillingCalculatorInterface;
use App\Domain\Tarif\AbstractTarifMeja;

final class PackageBillingCalculator implements BillingCalculatorInterface
{
    private const PAJAK_HIBURAN_PERSEN = 10.0;

    public function hitungTagihan(
        AbstractTarifMeja $strategiTarif,
        int $durasiMenit,
        int $totalItemTambahan,
        bool $isMember
    ): array {
        $rincianSewa = $strategiTarif->hitungTotalTarifSewa($durasiMenit, $isMember);
        $sewaSebelumPaket = (int) $rincianSewa['total_sewa_meja'];

        // Promo paket bundling durasi bermain
        $persenDiskonPaket = match (true) {
            $durasiMenit >= 240 => 25.0, // Paket Night Owl >= 4 jam
            $durasiMenit >= 180 => 18.0, // Paket 3 Jam
            $durasiMenit >= 120 => 10.0, // Paket 2 Jam
            default => 0.0,
        };

        $diskonPaket = (int) round($sewaSebelumPaket * ($persenDiskonPaket / 100));
        $totalSewaMeja = max(0, $sewaSebelumPaket - $diskonPaket);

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
            'diskon_paket' => $diskonPaket,
            'total_sewa_meja' => $totalSewaMeja,
            'total_item_tambahan' => $totalItemTambahan,
            'subtotal' => $subtotal,
            'pajak_hiburan' => $pajak,
            'grand_total' => $grandTotal,
        ];
    }

    public function getNamaMetodePerhitungan(): string
    {
        return 'Package Billing Calculator (Diskon Bundling 2-4 Jam + Pajak 10%)';
    }
}
