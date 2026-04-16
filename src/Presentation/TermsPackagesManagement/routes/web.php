<?php

use Illuminate\Support\Facades\Route;
use Src\Presentation\TermsPackagesManagement\Controllers\TermsPackageController;

Route::middleware(['auth'])->group(function () {
    Route::prefix('terms-packages')->name('terms-packages.')->group(function () {
        Route::get('/', [TermsPackageController::class, 'index'])
            ->name('index')
            ->middleware('can:terms-packages.view-any');

        Route::post('/', [TermsPackageController::class, 'store'])
            ->name('store');
        // ->middleware('can:terms-packages.manage');

        Route::put('/{id}', [TermsPackageController::class, 'update'])
            ->name('update');
        // ->middleware('can:terms-packages.manage');

        Route::delete('/{id}', [TermsPackageController::class, 'destroy'])
            ->name('destroy')
            ->middleware('can:terms-packages.manage');
    });
});
