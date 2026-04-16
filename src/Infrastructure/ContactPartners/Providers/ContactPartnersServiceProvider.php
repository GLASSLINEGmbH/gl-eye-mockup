<?php

declare(strict_types=1);

namespace Src\Infrastructure\ContactPartners\Providers;

use Illuminate\Support\ServiceProvider;
use Src\Domain\ContactPartners\Repositories\ContactPartnerRepositoryInterface;
use Src\Infrastructure\ContactPartners\Repositories\EloquentContactPartnerRepository;

/**
 * Service provider for the ContactPartners infrastructure layer.
 *
 * Registers repository bindings and loads routes.
 */
final class ContactPartnersServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Bind repository interface to Eloquent implementation
        $this->app->bind(
            ContactPartnerRepositoryInterface::class,
            EloquentContactPartnerRepository::class
        );
    }

    public function boot(): void
    {
        // Load routes from Presentation layer
        $this->loadRoutesFrom(
            base_path('src/Presentation/ContactPartnersManagement/routes/web.php')
        );
    }
}
