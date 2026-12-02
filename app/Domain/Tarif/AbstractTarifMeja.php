<?php

declare(strict_types=1);

namespace App\Domain\Tarif;

use App\Enums\TipeMejaEnum;

abstract class AbstractTarifMeja
{
    public function __construct(
        protected readonly TipeMejaEnum $tipeMeja,
        protected readonly float $persenDiskonMember
    ) {}

    public function getTipeMeja(): TipeMejaEnum
    {
        return $this->tipeMeja;
    }

    public function getPersenDiskonMember(): float
    {
        return $this->persenDiskonMember;
    }

    abstract public function hitungBiayaTambahan(int $durasiMenit): int;

    abstract public function getNamaPaketTarif(): string;

    /**
     * Template method polimorfik untuk menghitung rincian tarif sewa meja.
     *
     * @return array<string, int|float|string>
     */
    public function hitungTotalTarifSewa(int $durasiMenit, bool $isMember): array
    {
        $tarifDasar = $this->tipeMeja->hitungTarifDasar($durasiMenit);
        $biayaTambahan = $this->hitungBiayaTambahan($durasiMenit);
        $subtotalSewa = $tarifDasar + $biayaTambahan;

        $diskonMember = $isMember
            ? (int) round($subtotalSewa * ($this->persenDiskonMember / 100))
            : 0;

        $totalSetelahDiskon = max(0, $subtotalSewa - $diskonMember);

        return [
            'paket_tarif' => $this->getNamaPaketTarif(),
            'tipe_meja' => $this->tipeMeja->value,
            'tarif_per_jam' => $this->tipeMeja->tarifPerJam(),
            'durasi_menit' => $durasiMenit,
            'tarif_dasar' => $tarifDasar,
            'biaya_tambahan' => $biayaTambahan,
            'diskon_member' => $diskonMember,
            'total_sewa_meja' => $totalSetelahDiskon,
        ];
    }
}
