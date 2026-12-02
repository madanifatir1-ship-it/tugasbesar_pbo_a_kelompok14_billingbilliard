<?php

declare(strict_types=1);

namespace App\Enums;

enum StatusMejaEnum: string
{
    case TERSEDIA = 'tersedia';
    case DIGUNAKAN = 'digunakan';
    case BOOKING = 'booking';
    case MAINTENANCE = 'maintenance';

    public function bisaDipakai(): bool
    {
        return $this === self::TERSEDIA;
    }

    public function deskripsi(): string
    {
        return match ($this) {
            self::TERSEDIA => 'Meja kosong dan siap digunakan untuk sesi baru.',
            self::DIGUNAKAN => 'Meja sedang aktif dipakai bermain oleh pelanggan.',
            self::BOOKING => 'Meja sudah direservasi dan menunggu kedatangan pemain.',
            self::MAINTENANCE => 'Meja sedang dalam perawatan kain laken atau perbaikan.',
        };
    }
}
