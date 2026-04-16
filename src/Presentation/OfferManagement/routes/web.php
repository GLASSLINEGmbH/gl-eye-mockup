<?php

use Illuminate\Support\Facades\Route;
use Src\Presentation\OfferManagement\Controllers\OfferController;
use Src\Presentation\OfferManagement\Controllers\OfferTrackingController;

// Public Tracking Routes
Route::get('/offers/{offer}/tracking/pixel', [OfferTrackingController::class, 'pixel'])
    ->name('offers.tracking.pixel');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/offers', [OfferController::class, 'index'])
        ->name('offers.index')
        ->middleware('can:offers.view-any');

    Route::get('/offers/create', [OfferController::class, 'create'])
        ->name('offers.create')
        ->middleware('can:offers.create');

    Route::post('/offers', [OfferController::class, 'store'])
        ->name('offers.store')
        ->middleware('can:offers.create');

    Route::get('/offers/my', [OfferController::class, 'myOffers'])
        ->name('offers.myOffers')
        ->middleware('can:offers.view-any');

    Route::get('/offers/{offer}', [OfferController::class, 'show'])
        ->name('offers.show')
        ->middleware('can:offers.view-any');

    Route::get('/offers/{offer}/edit', [OfferController::class, 'edit'])
        ->name('offers.edit')
        ->middleware('can:offers.update');

    Route::put('/offers/{offer}', [OfferController::class, 'update'])
        ->name('offers.update')
        ->middleware('can:offers.update');

    Route::post('/offers/{offer}/step', [OfferController::class, 'updateStep'])
        ->name('offers.updateStep')
        ->middleware('can:offers.update');

    Route::post('/offers/{offer}/confirm', [OfferController::class, 'confirm'])
        ->name('offers.confirm')
        ->middleware('can:offers.update');

    Route::post('/offers/{offer}/unconfirm', [OfferController::class, 'unconfirm'])
        ->name('offers.unconfirm')
        ->middleware('can:offers.update');

    Route::post('/offers/{offer}/send', [OfferController::class, 'send'])
        ->name('offers.send')
        ->middleware('can:offers.update');

    Route::patch('/offers/{offer}/sales-stage', [OfferController::class, 'updateSalesStage'])
        ->name('offers.updateSalesStage')
        ->middleware('can:offers.update');

    Route::delete('/offers/{offer}', [OfferController::class, 'destroy'])
        ->name('offers.destroy')
        ->middleware('can:offers.update'); // Using update as delete isn't in default perms for orders yet

});
