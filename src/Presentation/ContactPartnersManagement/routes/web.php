<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Src\Presentation\ContactPartnersManagement\Controllers\ContactPartnerController;

Route::middleware(['web', 'auth'])->prefix('contact-partners')->name('contact-partners.')->group(function () {
    Route::get('/', [ContactPartnerController::class, 'index'])->name('index')->middleware('can:contact-partners.view-any');
    Route::post('/', [ContactPartnerController::class, 'store'])->name('store')->middleware('can:contact-partners.create');
    Route::get('/{contactPartner}', [ContactPartnerController::class, 'show'])->name('show')->middleware('can:contact-partners.view');
    Route::put('/{contactPartner}', [ContactPartnerController::class, 'update'])->name('update')->middleware('can:contact-partners.update');
    Route::delete('/{contactPartner}', [ContactPartnerController::class, 'destroy'])->name('destroy')->middleware('can:contact-partners.delete');
});
