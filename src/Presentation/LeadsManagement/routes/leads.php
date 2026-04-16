<?php

use Illuminate\Support\Facades\Route;
use Src\Presentation\LeadsManagement\Controllers\LeadsController;
use Src\Presentation\LeadsManagement\Controllers\LeadSearchController;

Route::middleware(['auth', 'verified'])->prefix('leads')->name('leads.')->group(function () {
    // List leads
    Route::get('/', [LeadsController::class, 'index'])->name('index');

    // Search leads (JSON)
    Route::get('/search', [LeadSearchController::class, 'search'])->name('search');

    // Create lead
    Route::post('/', [LeadsController::class, 'store'])->name('store');

    // Show single lead
    Route::get('/{id}', [LeadsController::class, 'show'])->name('show')->whereNumber('id');

    // Update lead status
    Route::patch('/{id}/status', [LeadsController::class, 'updateStatus'])->name('updateStatus');

    // Update lead priority
    Route::patch('/{id}/priority', [LeadsController::class, 'updatePriority'])->name('updatePriority');

    // Assign lead to users
    Route::patch('/{id}/assign', [LeadsController::class, 'assign'])->name('assign');

    // Add note to lead
    Route::post('/{id}/notes', [LeadsController::class, 'addNote'])->name('addNote');
    Route::patch('/notes/{noteId}', [LeadsController::class, 'updateNote'])->name('updateNote');
    Route::delete('/notes/{noteId}', [LeadsController::class, 'deleteNote'])->name('deleteNote');

    // Block lead
    Route::patch('/{id}/block', [LeadsController::class, 'block'])->name('block');

    // Unblock lead
    Route::patch('/{id}/unblock', [LeadsController::class, 'unblock'])->name('unblock');

    Route::patch('/{id}/interaction', [LeadsController::class, 'updateInteraction'])->name('updateInteraction');
    Route::post('/{id}/reminders', [LeadsController::class, 'storeReminder'])->name('storeReminder');
    Route::patch('/reminders/{reminderId}', [LeadsController::class, 'updateReminder'])->name('updateReminder');
    Route::delete('/reminders/{reminderId}', [LeadsController::class, 'deleteReminder'])->name('deleteReminder');
    Route::post('/{id}/files', [LeadsController::class, 'storeFile'])->name('storeFile');

    // Diagnosis
    Route::get('/diagnose', [LeadsController::class, 'diagnose'])->name('diagnose');
    Route::post('/auto-assign', [LeadsController::class, 'autoAssign'])->name('autoAssign');
    Route::post('/archive-zombies', [LeadsController::class, 'archiveZombies'])->name('archiveZombies');
    Route::post('/retry-geocoding', [LeadsController::class, 'retryGeocoding'])->name('retryGeocoding');
    Route::post('/clean-assignments', [LeadsController::class, 'cleanAssignments'])->name('cleanAssignments');
    Route::post('/fix-missing-stats', [LeadsController::class, 'fixMissingStats'])->name('fixMissingStats');
    Route::post('/fix-wrong-assignments', [LeadsController::class, 'fixWrongAssignments'])->name('fixWrongAssignments');

    // Import from SalesViewer
    Route::post('/import/salesviewer', [LeadsController::class, 'importSalesViewer'])->name('importSalesViewer');

    // Macth customers
    Route::post('/match-customers', [LeadsController::class, 'matchCustomers'])->name('matchCustomers');
});
