<?php

declare(strict_types=1);

namespace Src\Infrastructure\Users\Providers;

use Illuminate\Support\ServiceProvider;
use Src\Domain\Users\Repositories\UserRepositoryInterface;
use Src\Infrastructure\Users\Persistence\Repositories\EloquentUserRepository;

/**
 * Service provider for the Users infrastructure layer.
 *
 * Registers repository bindings and loads routes.
 */
final class UsersServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Bind repository interface to Eloquent implementation
        $this->app->bind(
            UserRepositoryInterface::class,
            EloquentUserRepository::class
        );
    }

    public function boot(): void
    {
        // Load routes from Presentation layer
        $this->loadRoutesFrom(
            base_path('src/Presentation/UsersManagement/routes/users.php')
        );
    }
}
