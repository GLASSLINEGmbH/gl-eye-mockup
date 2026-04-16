<?php

use Illuminate\Support\Facades\Route;
use Src\Presentation\AnalyticsManagement\Controllers\AnalyticsDashboardController;
use Src\Presentation\AnalyticsManagement\Controllers\MapsAnalyticsController;
use Src\Presentation\AnalyticsManagement\Controllers\StageOffersController;

// Dashboard routes (formerly Analytics)
Route::middleware(['auth'])->prefix('dashboard')->name('dashboard.')->group(function () {
    // Main dashboard
    Route::get('/', [AnalyticsDashboardController::class, 'index'])->name('index');

    // Stage offers (JSON) — used by pipeline card dialog infinite scroll
    Route::get('/offers/stage/{stage}', [StageOffersController::class, 'index'])->name('offers.stage');

    // Maps Analytics
    Route::prefix('maps')->name('maps.')->group(function () {
        Route::get('/', [MapsAnalyticsController::class, 'index'])->name('index');
        Route::get('/seller/{userId}', [MapsAnalyticsController::class, 'sellerDetail'])->name('seller');
        Route::get('/export', [MapsAnalyticsController::class, 'exportData'])->name('export');
    });
});
