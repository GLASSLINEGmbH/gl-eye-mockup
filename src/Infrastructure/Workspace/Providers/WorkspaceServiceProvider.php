<?php

declare(strict_types=1);

namespace Src\Infrastructure\Workspace\Providers;

use Illuminate\Support\ServiceProvider;
use Src\Application\Workspace\Services\WorkspaceService;

class WorkspaceServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(WorkspaceService::class);
    }

    public function boot(): void
    {
        //
    }
}
