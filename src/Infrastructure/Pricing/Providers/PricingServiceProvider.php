<?php

declare(strict_types=1);

namespace Src\Infrastructure\Pricing\Providers;

use Illuminate\Support\ServiceProvider;
use Src\Domain\Pricing\Repositories\PriceListRepositoryInterface;
use Src\Domain\Pricing\Repositories\PriceRepositoryInterface;
use Src\Infrastructure\Pricing\Repositories\EloquentPriceListRepository;
use Src\Infrastructure\Pricing\Repositories\EloquentPriceRepository;

class PricingServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Bind repository interfaces to implementations
        $this->app->bind(
            PriceListRepositoryInterface::class,
            EloquentPriceListRepository::class
        );

        $this->app->bind(
            PriceRepositoryInterface::class,
            EloquentPriceRepository::class
        );
    }
}
