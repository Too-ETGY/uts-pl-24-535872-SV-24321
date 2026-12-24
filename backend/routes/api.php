<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\HealthController;
use App\Http\Controllers\Api\MetricsController;
use App\Http\Controllers\Api\NoteController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
| Base path: /api
*/

// Public routes
Route::get('/health', [HealthController::class, 'check'])->name('health');
Route::get('/metrics', [MetricsController::class, 'index'])->name('metrics');
Route::post('/login', [AuthController::class, 'login'])->name('login');

// Protected routes (Sanctum)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'me']);

    Route::apiResource('notes', NoteController::class);
});
