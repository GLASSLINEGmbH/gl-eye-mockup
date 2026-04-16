<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Src\Presentation\OfferManagement\Controllers\OfferController;

Route::middleware(['web', 'auth'])->group(function () {
    Route::post('/offers/{offer}/confirm', [OfferController::class, 'confirm'])
        ->name('api.offers.confirm')
        ->middleware('can:offers.update');

    Route::post('/offers/{offer}/unconfirm', [OfferController::class, 'unconfirm'])
        ->name('api.offers.unconfirm')
        ->middleware('can:offers.update');

    Route::post('/offers/{offer}/step', [OfferController::class, 'updateStep'])
        ->name('api.offers.update-step')
        ->middleware('can:offers.update');

    Route::get('/offers/my', [OfferController::class, 'myOffers'])
        ->name('api.offers.my')
        ->middleware('can:offers.view-any');

    Route::get('/offers/{offer}/pdf', [\Src\Presentation\OfferManagement\Controllers\OfferPdfController::class, 'show'])
        ->name('api.offers.pdf')
        ->middleware('can:offers.view-any');
});
