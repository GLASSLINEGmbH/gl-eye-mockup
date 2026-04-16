<?php

use Illuminate\Support\Facades\Route;
use Src\Presentation\WorkspaceManagement\Controllers\WorkspaceController;

Route::middleware(['auth'])->group(function () {
    Route::post('/workspace/switch', [WorkspaceController::class, 'switch'])
        ->name('workspace.switch');
});
