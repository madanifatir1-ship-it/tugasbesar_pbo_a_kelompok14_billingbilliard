<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'status' => true,
        'message' => 'BreakShot Billiard Billing API — Pure Backend JSON Service. Gunakan prefix /api.',
        'api_base_url' => url('/api'),
    ]);
});
