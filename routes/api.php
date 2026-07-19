<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BillingController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function (): void {
    Route::post('/register', [AuthController::class, 'register'])
        ->middleware('throttle:10,1');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:10,1');

    Route::get('/billing/plans', [BillingController::class, 'plans']);

    Route::middleware(['auth:api', 'tenant', 'tenant.match'])->group(function (): void {
        Route::get('/me', [AuthController::class, 'me']);
        Route::post('/logout', [AuthController::class, 'logout']);

        Route::get('/billing/subscription', [BillingController::class, 'current']);
        Route::post('/billing/subscribe', [BillingController::class, 'subscribe'])
            ->middleware('throttle:20,1');
        Route::post('/billing/cancel', [BillingController::class, 'cancel'])
            ->middleware('throttle:20,1');
    });
});
