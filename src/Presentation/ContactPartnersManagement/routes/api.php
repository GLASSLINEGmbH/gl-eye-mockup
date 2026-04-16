<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Src\Presentation\ContactPartnersManagement\Controllers\Api\ContactPartnerApiController;

Route::prefix('contact-partners')->name('api.contact-partners.')->group(function () {
    Route::post('/', [ContactPartnerApiController::class, 'store'])->name('store');
    Route::put('/{contactPartner}', [ContactPartnerApiController::class, 'update'])->name('update'); // PUT for JSON

    Route::delete('/{contactPartner}', [ContactPartnerApiController::class, 'destroy'])->name('destroy');
});
