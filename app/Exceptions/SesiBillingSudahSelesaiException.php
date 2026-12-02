<?php

declare(strict_types=1);

namespace App\Exceptions;

final class SesiBillingSudahSelesaiException extends BilliardDomainException
{
    public function __construct(
        public readonly string $kodeSesi,
        public readonly string $statusSesi,
        public readonly string $waktuSelesai
    ) {
        parent::__construct(
            message: "Sesi billing '{$kodeSesi}' sudah ditutup dengan status '{$statusSesi}' dan tidak dapat dimodifikasi.",
            errorType: 'SESI_BILLING_SUDAH_SELESAI',
            httpStatus: 422,
            details: [
                'kode_sesi' => $kodeSesi,
                'status_sesi' => $statusSesi,
                'waktu_selesai' => $waktuSelesai,
            ]
        );
    }
}
