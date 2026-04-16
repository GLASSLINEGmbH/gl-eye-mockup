<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Src\Domain\Users\Entities\User;
use Src\Presentation\UsersManagement\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| Users Routes
|--------------------------------------------------------------------------
|
| Routes for user management functionality.
| All routes require authentication and are prefixed with /users.
|
*/

Route::middleware(['web', 'auth', 'verified'])->group(function () {
    Route::prefix('users')->name('users.')->group(function () {
        // List users - requires viewAny permission
        Route::get('/', [UserController::class, 'index'])
            ->name('index')
            ->middleware('can:viewAny,'.User::class);

        // Invite user (create page) - requires create permission
        Route::get('/invite', [UserController::class, 'invite'])
            ->name('invite')
            ->middleware('can:create,'.User::class);

        // Create user - requires create permission
        Route::post('/', [UserController::class, 'store'])
            ->name('store')
            ->middleware('can:create,'.User::class);

        // View user - requires view permission (includes self)
        Route::get('/{user}', [UserController::class, 'show'])
            ->name('show')
            ->where('user', '[0-9]+')
            ->middleware('can:view,user');

        // Update user - requires update permission (includes self)
        Route::put('/{user}', [UserController::class, 'update'])
            ->name('update')
            ->where('user', '[0-9]+')
            ->middleware('can:update,user');

        // Delete user - requires delete permission
        Route::delete('/{user}', [UserController::class, 'destroy'])
            ->name('destroy')
            ->where('user', '[0-9]+')
            ->middleware('can:delete,user');

        // Deactivate user - requires manage permission
        Route::post('/{user}/deactivate', [UserController::class, 'deactivate'])
            ->name('deactivate')
            ->where('user', '[0-9]+')
            ->middleware('can:delete,user');

        // Restore user - requires manage permission
        Route::post('/{user}/restore', [UserController::class, 'restore'])
            ->name('restore')
            ->where('user', '[0-9]+')
            ->middleware('can:restore,user');

        // Send password reset link
        Route::post('/{user}/password-reset', [UserController::class, 'sendPasswordReset'])
            ->name('send-password-reset')
            ->where('user', '[0-9]+')
            ->middleware('can:update,user');
    });
});
