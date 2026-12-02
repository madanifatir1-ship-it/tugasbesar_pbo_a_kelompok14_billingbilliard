<?php

declare(strict_types=1);

namespace App\Exceptions;

final class DurasiBillingTidakValidException extends BilliardDomainException
{
    public function __construct(
        public readonly int $durasiDiminta,
        public readonly int $minimalDurasi,
        public readonly string $tipeMeja
    ) {
        parent::__construct(
            message: "Durasi bermain {$durasiDiminta} menit tidak memenuhi syarat minimal {$minimalDurasi} menit untuk meja tipe '{$tipeMeja}'.",
            errorType: 'DURASI_BILLING_TIDAK_VALID',
            httpStatus: 422,
            details: [
                'durasi_diminta_menit' => $durasiDiminta,
                'minimal_durasi_menit' => $minimalDurasi,
                'tipe_meja' => $tipeMeja,
            ]
        );
    }
}
