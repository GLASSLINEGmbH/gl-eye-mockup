<?php

use Illuminate\Support\Facades\Route;
use Src\Presentation\CalendarManagement\Controllers\CalendarEventController;

Route::middleware(['web', 'auth', 'calendar.feature'])->group(function () {
    Route::prefix('calendar')->name('calendar.')->group(function () {
        Route::get('/', [CalendarEventController::class, 'index'])->name('index');
        Route::post('/events', [CalendarEventController::class, 'store'])->name('events.store');
        Route::get('/events/{event}', [CalendarEventController::class, 'show'])->name('events.show');
        Route::put('/events/{event}', [CalendarEventController::class, 'update'])->name('events.update');
        Route::delete('/events/{event}', [CalendarEventController::class, 'destroy'])->name('events.destroy');
    });
});
