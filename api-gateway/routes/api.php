<?php

use App\Presentation\Http\Controllers\Api\AuthGatewayController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function (): void {
    Route::middleware('throttle:auth-public')->group(function (): void {
        Route::post('register', [AuthGatewayController::class, 'register']);
        Route::post('login', [AuthGatewayController::class, 'login']);
        Route::get('email/verify/{id}/{hash}', [AuthGatewayController::class, 'verifyEmail']);
    });

    Route::middleware(['throttle:auth-protected', 'gateway.user'])->group(function (): void {
        Route::post('logout', [AuthGatewayController::class, 'logout']);
        Route::get('me', [AuthGatewayController::class, 'me']);
    });
});
