<?php

use App\Http\Controllers\Api\LaporanBillingController;
use App\Http\Controllers\Api\MejaBilliardController;
use App\Http\Controllers\Api\SesiBillingController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'status' => true,
        'application' => 'BreakShot Billiard Billing API',
        'version' => '1.0.0',
        'author' => [
            'Muhammad Faathir Madani (4525210100)',
            'Farid Zhahir Muttaqin (4525210105)',
        ],
        'endpoints' => [
            'GET /api/meja',
            'GET /api/meja/{kodeMeja}',
            'POST /api/meja',
            'PATCH /api/meja/{kodeMeja}/status',
            'GET /api/sesi',
            'GET /api/sesi/{kodeSesi}',
            'POST /api/sesi/mulai',
            'POST /api/sesi/{kodeSesi}/item',
            'POST /api/sesi/{kodeSesi}/checkout',
            'GET /api/laporan/ringkasan',
        ],
    ]);
});

// Manajemen Meja Billiard
Route::prefix('meja')->group(function (): void {
    Route::get('/', [MejaBilliardController::class, 'index']);
    Route::get('/{kodeMeja}', [MejaBilliardController::class, 'show']);
    Route::post('/', [MejaBilliardController::class, 'store']);
    Route::patch('/{kodeMeja}/status', [MejaBilliardController::class, 'updateStatus']);
});

// Transaksi Sesi Billing & Kasir
Route::prefix('sesi')->group(function (): void {
    Route::get('/', [SesiBillingController::class, 'index']);
    Route::get('/{kodeSesi}', [SesiBillingController::class, 'show']);
    Route::post('/mulai', [SesiBillingController::class, 'mulai']);
    Route::post('/{kodeSesi}/item', [SesiBillingController::class, 'tambahItem']);
    Route::post('/{kodeSesi}/checkout', [SesiBillingController::class, 'checkout']);
});

// Laporan Ringkasan Operasional
Route::get('/laporan/ringkasan', [LaporanBillingController::class, 'ringkasan']);
