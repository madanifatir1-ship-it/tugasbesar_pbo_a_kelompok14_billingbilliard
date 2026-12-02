<?php

declare(strict_types=1);

namespace App\Exceptions;

final class PembayaranKurangException extends BilliardDomainException
{
    public readonly int $kekurangan;

    public function __construct(
        public readonly string $kodeSesi,
        public readonly int $totalTagihan,
        public readonly int $jumlahBayar
    ) {
        $this->kekurangan = max(0, $totalTagihan - $jumlahBayar);

        parent::__construct(
            message: "Nominal pembayaran untuk sesi '{$kodeSesi}' kurang sebesar Rp " . number_format($this->kekurangan, 0, ',', '.') . '.',
            errorType: 'PEMBAYARAN_KURANG',
            httpStatus: 422,
            details: [
                'kode_sesi' => $kodeSesi,
                'total_tagihan' => $totalTagihan,
                'jumlah_bayar' => $jumlahBayar,
                'kekurangan' => $this->kekurangan,
            ]
        );
    }
}
