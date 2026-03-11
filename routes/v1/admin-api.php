<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\Admin\AdminController;
use App\Http\Controllers\Api\V1\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Api\V1\Admin\UserVerificationController;
use App\Http\Controllers\Api\V1\Admin\RateSettingController;
use App\Http\Controllers\Api\V1\Admin\SettingController;
use App\Http\Controllers\Api\V1\Auth\AuthController as V1AuthController;

// ─────────────────────────────────────────────────────────
// V1 AUTH ROUTES (for admin panel)
// ─────────────────────────────────────────────────────────
Route::prefix('v1/auth')->group(function () {
    Route::post('/login', [V1AuthController::class, 'login']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/profile', [V1AuthController::class, 'profile']);
        Route::post('/profile/update', [V1AuthController::class, 'updateProfile']);
        Route::post('/logout', [V1AuthController::class, 'logout']);
    });
});

// ─────────────────────────────────────────────────────────
// ADMIN PANEL APIs (requires admin role)
// ─────────────────────────────────────────────────────────
Route::prefix('v1')->middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::prefix('admin')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard']);

        Route::get('/users', [UserVerificationController::class, 'index']);
        Route::get('/users/{id}', [UserVerificationController::class, 'show']);
        Route::post('/users/{id}/approve', [UserVerificationController::class, 'approve']);
        Route::post('/users/{id}/reject', [UserVerificationController::class, 'reject']);

        Route::get('/products', [AdminProductController::class, 'index']);
        Route::post('/products/import', [AdminProductController::class, 'import']);
        Route::get('/products/{id}', [AdminProductController::class, 'show']);
        Route::get('/products/{id}/workflow', [AdminProductController::class, 'workflow']);

        Route::get('/rates', [RateSettingController::class, 'index']);
        Route::post('/rates', [RateSettingController::class, 'store']);

        Route::get('/settings', [SettingController::class, 'index']);
        Route::post('/settings', [SettingController::class, 'store']);
    });
});
