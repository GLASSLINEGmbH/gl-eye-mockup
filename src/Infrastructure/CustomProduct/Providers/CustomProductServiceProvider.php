<?php

declare(strict_types=1);

namespace Src\Infrastructure\CustomProduct\Providers;

use Illuminate\Support\ServiceProvider;
use Src\Domain\CustomProduct\Repositories\CustomProductRepositoryInterface;
use Src\Infrastructure\CustomProduct\Repositories\EloquentCustomProductRepository;

class CustomProductServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(
            CustomProductRepositoryInterface::class,
            EloquentCustomProductRepository::class
        );
    }

    public function boot(): void
    {
        // Routes will be loaded via the presentation layer
    }
}
