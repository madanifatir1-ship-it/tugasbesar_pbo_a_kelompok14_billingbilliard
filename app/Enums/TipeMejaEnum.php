<?php

declare(strict_types=1);

namespace App\Enums;

use App\Domain\Tarif\AbstractTarifMeja;
use App\Domain\Tarif\TarifMejaRegular;
use App\Domain\Tarif\TarifMejaTournament;
use App\Domain\Tarif\TarifMejaVip;

enum TipeMejaEnum: string
{
    case REGULAR = 'regular';
    case VIP = 'vip';
    case TOURNAMENT = 'tournament';

    public function tarifPerJam(): int
    {
        return match ($this) {
            self::REGULAR => 45000,
            self::VIP => 85000,
            self::TOURNAMENT => 110000,
        };
    }

    public function minimalMenit(): int
    {
        return match ($this) {
            self::REGULAR => 60,
            self::VIP => 60,
            self::TOURNAMENT => 120,
        };
    }

    /**
     * @return array<int, string>
     */
    public function fasilitas(): array
    {
        return match ($this) {
            self::REGULAR => [
                'Meja 9-Feet Standar',
                '2 Stik House Cue',
                '1 Set Bola Aramith Standard',
                'Kapur Master Chalk',
            ],
            self::VIP => [
                'Ruangan Privat Ber-AC',
                'Meja 9-Feet Kain Simonis 860',
                '4 Stik Maple Premium',
                '1 Set Bola Aramith Pro-Cup',
                'Free 2 Pitcher Es Teh',
            ],
            self::TOURNAMENT => [
                'Meja Standar Turnamen WPA 9-Feet',
                'Lampu LED Anti-Bayangan Kompetisi',
                'Bola Aramith Tournament TV Pro-Cup',
                'Papan Skor Digital & Rest Cue Lengkap',
            ],
        };
    }

    public function hitungTarifDasar(int $durasiMenit): int
    {
        $jamTagih = (int) ceil($durasiMenit / 60);

        return max(1, $jamTagih) * $this->tarifPerJam();
    }

    public function buatStrategiTarif(): AbstractTarifMeja
    {
        return match ($this) {
            self::REGULAR => new TarifMejaRegular(),
            self::VIP => new TarifMejaVip(),
            self::TOURNAMENT => new TarifMejaTournament(),
        };
    }
}
