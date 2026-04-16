<?php

declare(strict_types=1);

namespace Src\Infrastructure\Catalog\Persistence\Repositories;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Src\Domain\Catalog\Entities\ProductVariant;
use Src\Domain\Catalog\Repositories\ProductVariantRepositoryInterface;

final class EloquentProductVariantRepository implements ProductVariantRepositoryInterface
{
    public function findById(int $id): ?ProductVariant
    {
        return ProductVariant::find($id);
    }

    public function findBySku(string $sku): ?ProductVariant
    {
        return ProductVariant::where('sku', $sku)->first();
    }

    public function create(array $data): ProductVariant
    {
        return ProductVariant::create($data);
    }

    public function update(int $id, array $data): ProductVariant
    {
        $variant = ProductVariant::findOrFail($id);
        $variant->update($data);

        return $variant->fresh();
    }

    public function findOrCreate(array $searchCriteria, array $createData): ProductVariant
    {
        return ProductVariant::firstOrCreate($searchCriteria, $createData);
    }

    public function findByProductId(int $productId): Collection
    {
        return ProductVariant::where('product_id', $productId)->get();
    }

    public function findByCollectionId(int $collectionId): Collection
    {
        return ProductVariant::where('collection_id', $collectionId)->get();
    }

    public function linkCategoriesToCollections(array $categoryCollectionMap): void
    {
        foreach ($categoryCollectionMap as $categoryId => $collectionIds) {
            foreach ($collectionIds as $collectionId) {
                DB::table('category_collection')->updateOrInsert(
                    [
                        'category_id' => $categoryId,
                        'collection_id' => $collectionId,
                    ],
                    [
                        'sort' => 0,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]
                );
            }
        }
    }
}
