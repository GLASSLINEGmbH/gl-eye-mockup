<?php

use Illuminate\Support\Facades\Route;
use Src\Presentation\TerritoriesManagement\Controllers\UserTerritoriesController;

Route::middleware(['auth'])->prefix('profile/territories')->name('profile.territories.')->group(function () {
    Route::get('/', [UserTerritoriesController::class, 'index'])->name('index');
    Route::put('/', [UserTerritoriesController::class, 'update'])->name('update');
});
