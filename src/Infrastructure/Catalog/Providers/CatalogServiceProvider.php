<?php

declare(strict_types=1);

namespace Src\Infrastructure\Catalog\Providers;

use Illuminate\Support\ServiceProvider;
use Src\Domain\Catalog\Repositories\AttributeRepositoryInterface;
use Src\Domain\Catalog\Repositories\CategoryRepositoryInterface;
use Src\Domain\Catalog\Repositories\CollectionRepositoryInterface;
use Src\Domain\Catalog\Repositories\ProductRepositoryInterface;
use Src\Domain\Catalog\Repositories\ProductVariantRepositoryInterface;
use Src\Domain\Catalog\Repositories\UnitOfMeasureRepositoryInterface;
use Src\Infrastructure\Catalog\Persistence\Repositories\EloquentAttributeRepository;
use Src\Infrastructure\Catalog\Persistence\Repositories\EloquentProductVariantRepository;
use Src\Infrastructure\Catalog\Persistence\Repositories\EloquentUnitOfMeasureRepository;
use Src\Infrastructure\Catalog\Repositories\EloquentCategoryRepository;
use Src\Infrastructure\Catalog\Repositories\EloquentCollectionRepository;
use Src\Infrastructure\Catalog\Repositories\EloquentProductRepository;

class CatalogServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Bind repository interfaces to implementations
        $this->app->bind(
            ProductRepositoryInterface::class,
            EloquentProductRepository::class
        );

        $this->app->bind(
            CategoryRepositoryInterface::class,
            EloquentCategoryRepository::class
        );

        $this->app->bind(
            CollectionRepositoryInterface::class,
            EloquentCollectionRepository::class
        );

        $this->app->bind(
            AttributeRepositoryInterface::class,
            EloquentAttributeRepository::class
        );

        $this->app->bind(
            ProductVariantRepositoryInterface::class,
            EloquentProductVariantRepository::class
        );

        $this->app->bind(
            UnitOfMeasureRepositoryInterface::class,
            EloquentUnitOfMeasureRepository::class
        );
    }

    public function boot(): void
    {
        // Migrations are already in database/migrations
        // Routes are loaded via routes/web.php
    }
}
