<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\BillingService;
use Illuminate\Http\JsonResponse;

final class LaporanBillingController extends Controller
{
    public function __construct(
        private readonly BillingService $billingService
    ) {}

    public function ringkasan(): JsonResponse
    {
        return response()->json([
            'status' => true,
            'message' => 'Ringkasan laporan operasional & pendapatan billing billiard.',
            'data' => $this->billingService->ringkasanLaporan(),
        ]);
    }
}
