<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Src\Presentation\CustomersManagement\Controllers\CustomerController;
use Src\Presentation\CustomersManagement\Controllers\CustomerSearchController;

Route::middleware(['auth'])->prefix('customers')->name('customers.')->group(function () {
    Route::get('/', [CustomerController::class, 'index'])
        ->name('index')
        ->middleware('can:customers.view-any');

    Route::get('/search', [CustomerSearchController::class, 'search'])
        ->name('search')
        ->middleware('can:customers.view-any');

    Route::get('/create', [CustomerController::class, 'create'])
        ->name('create')
        ->middleware('can:customers.create');

    Route::post('/', [CustomerController::class, 'store'])
        ->name('store')
        ->middleware('can:customers.create');

    Route::get('/{customer}', [CustomerController::class, 'show'])
        ->name('show');
    // ->middleware('can:view,customer');

    Route::get('/{customer}/edit', [CustomerController::class, 'edit'])
        ->name('edit')
        ->middleware('can:customers.update');

    Route::put('/{customer}', [CustomerController::class, 'update'])
        ->name('update')
        ->middleware('can:customers.update');

    Route::delete('/{customer}', [CustomerController::class, 'destroy'])
        ->name('destroy')
        ->middleware('can:customers.delete');

    Route::post('/{customer}/restore', [CustomerController::class, 'restore'])
        ->name('restore')
        ->middleware('can:customers.delete'); // Reusing delete permission for restore

    Route::post('/{customer}/toggle-status', [CustomerController::class, 'toggleStatus'])
        ->name('toggle-status')
        ->middleware('can:customers.update');
});
