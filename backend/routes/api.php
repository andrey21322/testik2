<?php

declare(strict_types=1);

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\BankController;
use App\Http\Controllers\Api\V1\BranchController;
use App\Http\Controllers\Api\V1\ExchangeRateController;
use App\Http\Controllers\Api\V1\HealthController;
use App\Http\Controllers\Api\V1\NotificationController;
use App\Http\Controllers\Api\V1\SubscriptionController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes — Version 1
|--------------------------------------------------------------------------
*/

Route::get('/health', HealthController::class);

Route::prefix('v1')->group(function () {

    // ─── Public routes ────────────────────────────────────────────────────

    Route::prefix('auth')->group(function () {
        Route::post('register', [AuthController::class, 'register'])
            ->middleware('throttle:30,1');
        Route::post('login', [AuthController::class, 'login'])
            ->middleware('throttle:30,1');
    });

    // Banks — public read
    Route::prefix('banks')->group(function () {
        Route::get('/', [BankController::class, 'index']);
        Route::get('{slug}', [BankController::class, 'show']);
        Route::get('{slug}/branches', [BankController::class, 'branches']);
        Route::get('{slug}/rates', [BankController::class, 'rates']);
    });

    // Exchange rates — public read
    Route::prefix('rates')->group(function () {
        Route::get('/', [ExchangeRateController::class, 'index']);
        Route::get('nbu', [ExchangeRateController::class, 'nbu']);
        Route::get('{currency}', [ExchangeRateController::class, 'forCurrency'])
            ->where('currency', 'USD|EUR|GBP|CHF|PLN');
        Route::get('{currency}/average', [ExchangeRateController::class, 'average'])
            ->where('currency', 'USD|EUR|GBP|CHF|PLN');
        Route::get('{currency}/statistics', [ExchangeRateController::class, 'statistics'])
            ->where('currency', 'USD|EUR|GBP|CHF|PLN');
    });

    // Branches — public
    Route::prefix('branches')->group(function () {
        Route::get('nearby', [BranchController::class, 'nearby']);
    });

    // ─── Protected routes ──────────────────────────────────────────────────

    Route::middleware('auth:sanctum')->group(function () {

        Route::prefix('auth')->group(function () {
            Route::get('me', [AuthController::class, 'me']);
            Route::put('profile', [AuthController::class, 'updateProfile']);
            Route::post('logout', [AuthController::class, 'logout']);
        });

        Route::apiResource('subscriptions', SubscriptionController::class)
            ->only(['index', 'store', 'update', 'destroy']);

        Route::prefix('notifications')->group(function () {
            Route::get('/', [NotificationController::class, 'index']);
            Route::post('{notification}/read', [NotificationController::class, 'markRead']);
            Route::post('read-all', [NotificationController::class, 'markAllRead']);
        });
    });
});
