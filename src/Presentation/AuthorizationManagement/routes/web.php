<?php

use Illuminate\Support\Facades\Route;
use Src\Presentation\AuthorizationManagement\Controllers\PermissionController;
use Src\Presentation\AuthorizationManagement\Controllers\RoleController;

Route::middleware(['auth', 'verified'])->group(function () {

    // Roles
    // Roles
    Route::get('roles', [RoleController::class, 'index'])
        ->name('roles.index')
        ->middleware('can:roles.view-any');

    Route::post('roles', [RoleController::class, 'store'])
        ->name('roles.store')
        ->middleware('can:roles.create');

    Route::put('roles/{role}', [RoleController::class, 'update'])
        ->name('roles.update')
        ->middleware('can:roles.update');

    Route::delete('roles/{role}', [RoleController::class, 'destroy'])
        ->name('roles.destroy')
        ->middleware('can:roles.delete');

    // Permissions (Read-only for UI)
    Route::get('permissions', [PermissionController::class, 'index'])
        ->name('permissions.index')
        ->middleware('can:roles.view-any');

});
