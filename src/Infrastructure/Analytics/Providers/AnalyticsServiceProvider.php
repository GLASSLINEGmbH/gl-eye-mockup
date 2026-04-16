<?php

declare(strict_types=1);

namespace Src\Infrastructure\Analytics\Providers;

use Illuminate\Support\ServiceProvider;
use Src\Application\Analytics\Services\AnalyticsService;
use Src\Application\Maps\Services\MapsAnalyticsService;
use Src\Domain\Analytics\Repositories\AnalyticsRepositoryInterface;
use Src\Domain\Maps\Repositories\MapAnalyticsRepositoryInterface;
use Src\Infrastructure\Analytics\Repositories\EloquentAnalyticsRepository;
use Src\Infrastructure\Maps\Repositories\EloquentMapAnalyticsRepository;

final class AnalyticsServiceProvider extends ServiceProvider
{
    /**
     * Register services
     */
    public function register(): void
    {
        // Bind repository interfaces to implementations
        $this->app->bind(
            AnalyticsRepositoryInterface::class,
            EloquentAnalyticsRepository::class
        );

        $this->app->bind(
            MapAnalyticsRepositoryInterface::class,
            EloquentMapAnalyticsRepository::class
        );

        // Register AnalyticsService as singleton
        $this->app->singleton(AnalyticsService::class, function ($app) {
            return new AnalyticsService;
        });
    }

    /**
     * Bootstrap services
     */
    public function boot(): void
    {
        $this->loadRoutesFrom(
            base_path('src/Presentation/AnalyticsManagement/routes/analytics.php')
        );

        // Register Maps analytics provider
        $analyticsService = $this->app->make(AnalyticsService::class);
        $mapsAnalyticsService = $this->app->make(MapsAnalyticsService::class);

        $analyticsService->registerProvider('maps', $mapsAnalyticsService);

        // Future providers can be registered here:
        // $analyticsService->registerProvider('customers', $customersAnalyticsService);
        // $analyticsService->registerProvider('offers', $offersAnalyticsService);
    }
}
