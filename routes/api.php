<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\AuthController as ApiAuthController;
use App\Http\Controllers\Api\V1\DashboardController;

Route::prefix('v1')->as('api.v1.')->group(function () {
    // Auth (public)
    Route::post('/auth/login', [ApiAuthController::class, 'login'])
        ->middleware('throttle:login')
        ->name('auth.login');

    // Protected (Sanctum token)
    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/auth/me', [ApiAuthController::class, 'me'])->name('auth.me');
        Route::post('/auth/logout', [ApiAuthController::class, 'logout'])->name('auth.logout');
        Route::post('/auth/logout-all', [ApiAuthController::class, 'logoutAll'])->name('auth.logout_all');

        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');
    });
});
