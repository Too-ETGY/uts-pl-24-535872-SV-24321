<?php

use App\Http\Controllers\Api\HealthController;
use App\Http\Controllers\Api\MetricsController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/health', [HealthController::class, 'check'])->name('web.health');
Route::get('/metrics', [MetricsController::class, 'index'])->name('web.metrics');
