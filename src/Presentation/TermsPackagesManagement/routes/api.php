<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Src\Presentation\TermsPackagesManagement\Controllers\Api\TermsPackageApiController;

Route::prefix('terms-packages')->name('api.terms-packages.')->group(function () {
    Route::post('/', [TermsPackageApiController::class, 'store'])->name('store');
    Route::put('/{id}', [TermsPackageApiController::class, 'update'])->name('update');
    Route::delete('/{id}', [TermsPackageApiController::class, 'destroy'])->name('destroy');
});
