<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMejaRequest;
use App\Services\MejaBilliardService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class MejaBilliardController extends Controller
{
    public function __construct(
        private readonly MejaBilliardService $mejaService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $status = $request->query('status');
        $data = $this->mejaService->daftarSemuaMeja(is_string($status) ? $status : null);

        return response()->json([
            'status' => true,
            'message' => 'Daftar meja billiard berhasil diambil.',
            'total' => $data->count(),
            'data' => $data,
        ]);
    }

    public function show(string $kodeMeja): JsonResponse
    {
        return response()->json([
            'status' => true,
            'message' => "Detail meja billiard '{$kodeMeja}' ditemukan.",
            'data' => $this->mejaService->detailMeja($kodeMeja),
        ]);
    }

    public function store(StoreMejaRequest $request): JsonResponse
    {
        $meja = $this->mejaService->tambahMejaBaru($request->validated());

        return response()->json([
            'status' => true,
            'message' => 'Meja billiard baru berhasil ditambahkan.',
            'data' => $meja,
        ], 201);
    }

    public function updateStatus(Request $request, string $kodeMeja): JsonResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', 'in:tersedia,digunakan,booking,maintenance'],
        ]);

        $meja = $this->mejaService->ubahStatusMeja($kodeMeja, (string) $validated['status']);

        return response()->json([
            'status' => true,
            'message' => "Status meja '{$kodeMeja}' berhasil diperbarui.",
            'data' => $meja,
        ]);
    }
}
