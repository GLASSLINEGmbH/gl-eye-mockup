<?php

use Illuminate\Support\Facades\Route;
use Src\Presentation\PricingManagement\Controllers\PricingController;

Route::middleware(['auth', 'verified'])->prefix('pricing')->name('pricing.')->group(function () {
    Route::get('/', [PricingController::class, 'index'])
        ->name('index')
        ->middleware('can:catalog.manage-pricing');

    Route::get('/create', [PricingController::class, 'create'])
        ->name('create')
        ->middleware('can:catalog.manage-pricing');

    Route::post('/', [PricingController::class, 'store'])
        ->name('store')
        ->middleware('can:catalog.manage-pricing');

    Route::get('/{priceList}', [PricingController::class, 'show'])
        ->name('show')
        ->middleware('can:catalog.manage-pricing');

    Route::get('/{priceList}/edit', [PricingController::class, 'edit'])
        ->name('edit')
        ->middleware('can:catalog.manage-pricing');

    Route::put('/{priceList}', [PricingController::class, 'update'])
        ->name('update')
        ->middleware('can:catalog.manage-pricing');

    Route::delete('/{priceList}', [PricingController::class, 'destroy'])
        ->name('destroy')
        ->middleware('can:catalog.delete-pricing');

    // Price update route
    Route::patch('/{priceList}/prices/{price}', [PricingController::class, 'updatePrice'])
        ->name('prices.update')
        ->middleware('can:catalog.manage-pricing');

    // Custom product price update route
    Route::patch('/{priceList}/custom-products/{customProduct}', [PricingController::class, 'updateCustomProductPrice'])
        ->name('custom-products.update')
        ->middleware('can:catalog.manage-pricing');
});
