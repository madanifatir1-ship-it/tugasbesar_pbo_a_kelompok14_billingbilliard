<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CheckoutSesiRequest;
use App\Http\Requests\MulaiSesiRequest;
use App\Http\Requests\TambahItemSesiRequest;
use App\Services\BillingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class SesiBillingController extends Controller
{
    public function __construct(
        private readonly BillingService $billingService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $status = $request->query('status');
        $data = $this->billingService->daftarSemuaSesi(is_string($status) ? $status : null);

        return response()->json([
            'status' => true,
            'message' => 'Daftar sesi billing berhasil diambil.',
            'total' => $data->count(),
            'data' => $data,
        ]);
    }

    public function show(string $kodeSesi): JsonResponse
    {
        return response()->json([
            'status' => true,
            'message' => "Detail sesi billing '{$kodeSesi}' berhasil diambil.",
            'data' => $this->billingService->detailSesi($kodeSesi),
        ]);
    }

    public function mulai(MulaiSesiRequest $request): JsonResponse
    {
        $sesi = $this->billingService->mulaiSesi($request->validated());

        return response()->json([
            'status' => true,
            'message' => 'Sesi billing billiard berhasil dimulai.',
            'data' => $sesi,
        ], 201);
    }

    public function tambahItem(TambahItemSesiRequest $request, string $kodeSesi): JsonResponse
    {
        $sesi = $this->billingService->tambahItemTambahan($kodeSesi, $request->validated());

        return response()->json([
            'status' => true,
            'message' => 'Item tambahan berhasil ditambahkan ke sesi billing.',
            'data' => $sesi,
        ], 201);
    }

    public function checkout(CheckoutSesiRequest $request, string $kodeSesi): JsonResponse
    {
        $validated = $request->validated();
        $hasil = $this->billingService->checkoutSesi(
            kodeSesi: $kodeSesi,
            jumlahBayar: (int) $validated['jumlah_bayar'],
            overrideModeTarif: isset($validated['mode_tarif']) ? (string) $validated['mode_tarif'] : null
        );

        return response()->json([
            'status' => true,
            'message' => "Checkout dan pembayaran sesi '{$kodeSesi}' berhasil diselesaikan.",
            'data' => $hasil,
        ]);
    }
}
