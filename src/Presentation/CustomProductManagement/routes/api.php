<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Src\Presentation\CustomProductManagement\Controllers\CustomProductController;

Route::prefix('custom-products')->name('api.custom-products.')->group(function () {
    Route::get('/unit-of-measures', [CustomProductController::class, 'unitOfMeasures'])->name('unit-of-measures');
    Route::post('/', [CustomProductController::class, 'store'])->name('store');
    Route::put('/{customProduct}', [CustomProductController::class, 'update'])->name('update');
    Route::delete('/{customProduct}', [CustomProductController::class, 'destroy'])->name('destroy');
});
