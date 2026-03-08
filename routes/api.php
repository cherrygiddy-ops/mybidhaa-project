<?php

use App\Http\Controllers\Api\CustomerAuthController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes - MyBidhaa Marketplace
| Botble ecommerce routes load at /api/v1/ecommerce/ via EcommerceServiceProvider
|--------------------------------------------------------------------------
*/

// Health check
Route::get('/health', fn () => response()->json([
    'status'    => 'ok',
    'timestamp' => now()->toIso8601String(),
]));

// Customer authentication (rate-limited tightly to prevent brute force)
Route::prefix('v1/auth')->middleware('throttle:10,1')->group(function () {
    Route::post('login',  [CustomerAuthController::class, 'login']);
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('logout', [CustomerAuthController::class, 'logout']);
        Route::get('me',      [CustomerAuthController::class, 'me']);
    });
});
