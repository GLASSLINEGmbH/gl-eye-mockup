<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Src\Presentation\CustomersManagement\Controllers\Api\CustomerApiController;

Route::prefix('customers')->name('api.customers.')->group(function () {
    Route::get('/search', [CustomerApiController::class, 'search'])->name('search');
    Route::get('/{customer}', [CustomerApiController::class, 'show'])->name('show');
    Route::post('/', [CustomerApiController::class, 'store'])->name('store');
    Route::put('/{customer}', [CustomerApiController::class, 'update'])->name('update');
});
