<?php

use Illuminate\Support\Facades\Route;
use Src\Presentation\ReferenceDataManagement\Controllers\DeliveryTermTypeController;
use Src\Presentation\ReferenceDataManagement\Controllers\PaymentTermTypeController;
use Src\Presentation\ReferenceDataManagement\Controllers\ShippingMethodTypeController;

Route::middleware(['auth'])->prefix('reference-data')->name('reference-data.')->group(function () {
    // Payment Term Types
    Route::post('payment-terms', [PaymentTermTypeController::class, 'store'])
        ->name('payment-terms.store')
        ->middleware('can:reference-data.manage');

    Route::put('payment-terms/{id}', [PaymentTermTypeController::class, 'update'])
        ->name('payment-terms.update')
        ->middleware('can:reference-data.manage');

    Route::delete('payment-terms/{id}', [PaymentTermTypeController::class, 'destroy'])
        ->name('payment-terms.destroy')
        ->middleware('can:reference-data.manage');

    // Delivery Term Types
    Route::post('delivery-terms', [DeliveryTermTypeController::class, 'store'])
        ->name('delivery-terms.store')
        ->middleware('can:reference-data.manage');

    Route::put('delivery-terms/{id}', [DeliveryTermTypeController::class, 'update'])
        ->name('delivery-terms.update')
        ->middleware('can:reference-data.manage');

    Route::delete('delivery-terms/{id}', [DeliveryTermTypeController::class, 'destroy'])
        ->name('delivery-terms.destroy')
        ->middleware('can:reference-data.manage');

    // Shipping Method Types
    Route::post('shipping-methods', [ShippingMethodTypeController::class, 'store'])
        ->name('shipping-methods.store')
        ->middleware('can:reference-data.manage');

    Route::put('shipping-methods/{id}', [ShippingMethodTypeController::class, 'update'])
        ->name('shipping-methods.update')
        ->middleware('can:reference-data.manage');

    Route::delete('shipping-methods/{id}', [ShippingMethodTypeController::class, 'destroy'])
        ->name('shipping-methods.destroy')
        ->middleware('can:reference-data.manage');
});
