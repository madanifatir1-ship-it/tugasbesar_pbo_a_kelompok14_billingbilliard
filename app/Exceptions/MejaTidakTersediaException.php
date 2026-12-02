<?php

declare(strict_types=1);

namespace App\Exceptions;

final class MejaTidakTersediaException extends BilliardDomainException
{
    public function __construct(
        public readonly string $kodeMeja,
        public readonly string $statusSaatIni,
        public readonly string $waktuTersediaBerikutnya
    ) {
        parent::__construct(
            message: "Meja billiard '{$kodeMeja}' tidak dapat digunakan karena berstatus '{$statusSaatIni}'.",
            errorType: 'MEJA_TIDAK_TERSEDIA',
            httpStatus: 409,
            details: [
                'kode_meja' => $kodeMeja,
                'status_saat_ini' => $statusSaatIni,
                'estimasi_tersedia_berikutnya' => $waktuTersediaBerikutnya,
            ]
        );
    }
}
