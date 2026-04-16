<?php

declare(strict_types=1);

namespace Src\Domain\Catalog\Repositories;

use Illuminate\Support\Collection;
use Src\Domain\Catalog\Entities\ProductVariant;

interface ProductVariantRepositoryInterface
{
    /**
     * Find variant by ID.
     */
    public function findById(int $id): ?ProductVariant;

    /**
     * Find variant by SKU.
     */
    public function findBySku(string $sku): ?ProductVariant;

    /**
     * Create a new variant.
     */
    public function create(array $data): ProductVariant;

    /**
     * Update an existing variant.
     */
    public function update(int $id, array $data): ProductVariant;

    /**
     * Find or create variant.
     */
    public function findOrCreate(array $searchCriteria, array $createData): ProductVariant;

    /**
     * Get variants by product ID.
     */
    public function findByProductId(int $productId): Collection;

    /**
     * Get variants by collection ID.
     */
    public function findByCollectionId(int $collectionId): Collection;

    /**
     * Link product categories to collections in bulk.
     *
     * @param  array<int, array<int>>  $categoryCollectionMap  [category_id => [collection_ids]]
     */
    public function linkCategoriesToCollections(array $categoryCollectionMap): void;
}
