<?php

declare(strict_types=1);

namespace Src\Infrastructure\ErrorLogs\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Src\Application\ErrorLogs\Services\ErrorFingerprintService;
use Src\Application\ErrorLogs\Services\ErrorLogService;
use Src\Domain\ErrorLogs\Entities\ErrorLog;
use Src\Domain\ErrorLogs\Policies\ErrorLogPolicy;
use Src\Domain\ErrorLogs\Repositories\ErrorLogRepositoryInterface;
use Src\Infrastructure\ErrorLogs\Repositories\EloquentErrorLogRepository;

/**
 * Service provider for the ErrorLogs module.
 */
class ErrorLogsServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        // Bind repository interface to implementation
        $this->app->bind(
            ErrorLogRepositoryInterface::class,
            EloquentErrorLogRepository::class
        );

        // Register services as singletons
        $this->app->singleton(ErrorFingerprintService::class);
        $this->app->singleton(ErrorLogService::class);
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Register policy
        Gate::policy(ErrorLog::class, ErrorLogPolicy::class);

        // Register custom gate for viewing error logs (Super Admin only)
        Gate::define('viewErrorLogs', function ($user) {
            return $user->hasRole('Super Admin');
        });
    }
}
