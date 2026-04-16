<?php

declare(strict_types=1);

namespace Src\Infrastructure\Calendar\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Src\Application\Calendar\Services\CalendarService;
use Src\Domain\Calendar\Entities\CalendarEvent;
use Src\Domain\Calendar\Policies\CalendarEventPolicy;
use Src\Domain\Calendar\Repositories\CalendarEventRepositoryInterface;
use Src\Infrastructure\Calendar\Repositories\EloquentCalendarEventRepository;

/**
 * Service provider for the Calendar module.
 */
class CalendarServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        // Bind repository interface to implementation
        $this->app->bind(
            CalendarEventRepositoryInterface::class,
            EloquentCalendarEventRepository::class
        );

        // Register service as singleton
        $this->app->singleton(CalendarService::class);
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Register policy
        Gate::policy(CalendarEvent::class, CalendarEventPolicy::class);
    }
}
