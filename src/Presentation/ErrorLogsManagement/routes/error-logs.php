<?php

use Illuminate\Support\Facades\Route;
use Src\Presentation\ErrorLogsManagement\Controllers\ErrorLogController;

/*
|--------------------------------------------------------------------------
| Error Logs Routes
|--------------------------------------------------------------------------
|
| Routes for the admin error monitoring dashboard.
| All routes are protected by authentication and admin role check.
|
*/

Route::middleware(['auth'])
    ->prefix('admin/error-logs')
    ->name('admin.error-logs.')
    ->group(function () {
        // Dashboard
        Route::get('/', [ErrorLogController::class, 'index'])->name('index');

        // Statistics API (for AJAX refresh)
        Route::get('/statistics', [ErrorLogController::class, 'statistics'])->name('statistics');

        // Export to CSV
        Route::get('/export', [ErrorLogController::class, 'export'])->name('export');

        // Purge (delete by date range)
        Route::delete('/purge', [ErrorLogController::class, 'purge'])->name('purge');

        // Single error view
        Route::get('/{errorLog}', [ErrorLogController::class, 'show'])->name('show');

        // Update status
        Route::patch('/{errorLog}/status', [ErrorLogController::class, 'updateStatus'])->name('update-status');
    });
