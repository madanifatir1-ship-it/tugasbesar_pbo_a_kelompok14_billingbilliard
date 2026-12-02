<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Exceptions\DurasiBillingTidakValidException;
use App\Exceptions\MejaTidakTersediaException;
use App\Exceptions\PembayaranKurangException;
use App\Exceptions\SesiBillingSudahSelesaiException;
use PHPUnit\Framework\TestCase;

final class CustomExceptionTest extends TestCase
{
    public function test_meja_tidak_tersedia_exception_membawa_data_spesifik(): void
    {
        $exception = new MejaTidakTersediaException('VIP-01', 'digunakan', '2026-12-02 22:00:00');
        $payload = $exception->toArray();

        $this->assertSame(409, $exception->getHttpStatus());
        $this->assertSame('MEJA_TIDAK_TERSEDIA', $payload['error_type']);
        $this->assertSame('VIP-01', $payload['details']['kode_meja']);
        $this->assertSame('digunakan', $payload['details']['status_saat_ini']);
    }

    public function test_sesi_billing_sudah_selesai_exception_membawa_data_spesifik(): void
    {
        $exception = new SesiBillingSudahSelesaiException('SESI-001', 'selesai', '2026-12-02 21:00:00');
        $payload = $exception->toArray();

        $this->assertSame(422, $exception->getHttpStatus());
        $this->assertSame('SESI_BILLING_SUDAH_SELESAI', $payload['error_type']);
        $this->assertSame('SESI-001', $payload['details']['kode_sesi']);
    }

    public function test_pembayaran_kurang_exception_menghitung_nominal_kekurangan(): void
    {
        $exception = new PembayaranKurangException('SESI-002', 150000, 100000);
        $payload = $exception->toArray();

        $this->assertSame(50000, $exception->kekurangan);
        $this->assertSame('PEMBAYARAN_KURANG', $payload['error_type']);
        $this->assertSame(50000, $payload['details']['kekurangan']);
    }

    public function test_durasi_billing_tidak_valid_exception_membawa_minimal_durasi(): void
    {
        $exception = new DurasiBillingTidakValidException(60, 120, 'tournament');
        $payload = $exception->toArray();

        $this->assertSame('DURASI_BILLING_TIDAK_VALID', $payload['error_type']);
        $this->assertSame(60, $payload['details']['durasi_diminta_menit']);
        $this->assertSame(120, $payload['details']['minimal_durasi_menit']);
    }
}
