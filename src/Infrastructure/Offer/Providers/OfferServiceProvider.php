<?php

declare(strict_types=1);

namespace Src\Infrastructure\Offer\Providers;

use Illuminate\Support\ServiceProvider;
use Src\Domain\Offer\Repositories\OfferItemRepositoryInterface;
use Src\Domain\Offer\Repositories\OfferRepositoryInterface;
use Src\Domain\Offer\Repositories\OfferTemplateRepositoryInterface;
use Src\Infrastructure\Offer\Repositories\EloquentOfferItemRepository;
use Src\Infrastructure\Offer\Repositories\EloquentOfferRepository;
use Src\Infrastructure\Offer\Repositories\EloquentOfferTemplateRepository;

class OfferServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Bind repository interfaces to implementations
        $this->app->bind(
            OfferRepositoryInterface::class,
            EloquentOfferRepository::class
        );

        $this->app->bind(
            OfferItemRepositoryInterface::class,
            EloquentOfferItemRepository::class
        );

        $this->app->bind(
            OfferTemplateRepositoryInterface::class,
            EloquentOfferTemplateRepository::class
        );
    }

    public function boot(): void
    {
        // Migrations are already in database/migrations
        // Routes will be loaded via routes/web.php
    }
}
