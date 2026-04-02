<?php

use App\Http\Controllers\Admin\ImportFileController;
use App\Http\Controllers\Admin\SyncController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InventoryController;
use Illuminate\Support\Facades\Route;

// Public auth routes
Route::post('/login', [AuthController::class, 'login']);

// Protected routes (require Sanctum session auth)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    // Dashboard stats — accessible by all authenticated users
    Route::get('/dashboard/stats', [DashboardController::class, 'stats']);

    // Inventory — accessible by all authenticated users
    Route::get('/inventory', [InventoryController::class, 'index']);

    // Admin-only routes
    Route::middleware('role:admin')->prefix('admin')->group(function () {
        Route::apiResource('users', UserController::class)->except(['show']);
        Route::get('/import-files', [ImportFileController::class, 'index']);
        Route::get('/import-files/{importFile}', [ImportFileController::class, 'show']);
        Route::post('/sync', [SyncController::class, 'trigger']);
    });
});
