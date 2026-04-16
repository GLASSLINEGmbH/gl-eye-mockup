<?php

declare(strict_types=1);

namespace Src\Infrastructure\Customers\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Src\Domain\Customers\Repositories\CustomerRepositoryInterface;
use Src\Infrastructure\Customers\Repositories\EloquentCustomerRepository;

class CustomersServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Bind repository interface to implementation
        $this->app->bind(
            CustomerRepositoryInterface::class,
            EloquentCustomerRepository::class
        );
    }

    public function boot(): void
    {
        // Load migrations
        $this->loadMigrationsFrom(__DIR__.'/../../../database/migrations');

        // Load routes
        if (file_exists($routes = __DIR__.'/../../Presentation/CustomersManagement/routes/web.php')) {
            Route::middleware('web')->group($routes);
        }
    }
}
