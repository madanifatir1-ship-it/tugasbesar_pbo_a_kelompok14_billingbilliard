<?php

declare(strict_types=1);

namespace App\Enums;

enum StatusSesiEnum: string
{
    case AKTIF = 'aktif';
    case SELESAI = 'selesai';
    case DIBATALKAN = 'dibatalkan';

    public function isSelesai(): bool
    {
        return $this === self::SELESAI || $this === self::DIBATALKAN;
    }

    public function bisaDitambahItem(): bool
    {
        return $this === self::AKTIF;
    }
}
