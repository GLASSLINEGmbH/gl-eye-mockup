<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Src\Presentation\ReferenceDataManagement\Controllers\Api\ReferenceDataApiController;

Route::prefix('reference-data')->name('api.reference-data.')->group(function () {
    Route::post('/{type}', [ReferenceDataApiController::class, 'store'])->name('store');
    Route::put('/{type}/{id}', [ReferenceDataApiController::class, 'update'])->name('update');
    Route::delete('/{type}/{id}', [ReferenceDataApiController::class, 'destroy'])->name('destroy');
});
