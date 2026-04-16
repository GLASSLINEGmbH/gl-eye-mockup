<?php

use Src\Presentation\MapsManagement\Controllers\MapController;
use Src\Presentation\MapsManagement\Controllers\MapVisitController;
use Src\Presentation\MapsManagement\Controllers\PlannedRouteController;

Route::middleware(['auth'])->prefix('maps')->name('maps.')->group(function () {
    Route::get('/', [MapController::class, 'index'])->name('index');
    Route::get('/load-data', [MapController::class, 'loadMapData'])->name('load-data');
    Route::get('/my-activity/{userId?}', [MapController::class, 'getMyActivity'])->name('my-activity');
    Route::get('/global-activity', [MapController::class, 'getGlobalActivity'])->name('global-activity');
    Route::get('/point-details/{id}/{type}', [MapController::class, 'getPointDetails'])->name('point-details');
    Route::get('/visits/{id}', [MapVisitController::class, 'show'])->name('visit.show');
    Route::patch('/visits/{id}', [MapVisitController::class, 'update'])->name('visit.update');
    Route::delete('/visits/{id}', [MapVisitController::class, 'destroy'])->name('visit.destroy');

    Route::prefix('customers/{id}')->name('customer.')->group(function () {
        Route::patch('/', [MapController::class, 'updateCustomer'])->name('update');
        Route::post('/visit', [MapVisitController::class, 'store'])->name('visit');
        Route::get('/history', [MapVisitController::class, 'index'])->name('history');
        Route::get('/offers', [MapController::class, 'getOffers'])->name('offers');
    });

    Route::prefix('leads/{id}')->name('lead.')->group(function () {
        Route::patch('/', [MapController::class, 'updateLead'])->name('update');
        Route::post('/visit', [MapVisitController::class, 'store'])->name('visit');
        Route::get('/history', [MapVisitController::class, 'index'])->name('history');
    });

    // Planned Routes (user-specific)
    Route::prefix('routes')->name('routes.')->group(function () {
        Route::get('/', [PlannedRouteController::class, 'index'])->name('index');
        Route::post('/', [PlannedRouteController::class, 'store'])->name('store');
        Route::get('/{id}', [PlannedRouteController::class, 'show'])->name('show');
        Route::put('/{id}', [PlannedRouteController::class, 'update'])->name('update');
        Route::delete('/{id}', [PlannedRouteController::class, 'destroy'])->name('destroy');
    });
});
