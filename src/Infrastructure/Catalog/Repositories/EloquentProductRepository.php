<?php

declare(strict_types=1);

namespace Src\Infrastructure\Catalog\Repositories;

use Illuminate\Support\Collection;
use Src\Domain\Catalog\Entities\Product;
use Src\Domain\Catalog\Repositories\ProductRepositoryInterface;

final class EloquentProductRepository implements ProductRepositoryInterface
{
    public function findById(int $id): ?Product
    {
        return Product::with(['categories', 'collections', 'variants', 'images'])
            ->find($id);
    }

    public function findBySlug(string $slug): ?Product
    {
        return Product::with(['categories', 'collections', 'variants', 'images'])
            ->where('slug', $slug)
            ->first();
    }

    public function findByCategoryIds(array $categoryIds): Collection
    {
        return Product::whereHas('categories', function ($q) use ($categoryIds) {
            $q->whereIn('categories.id', $categoryIds);
        })
            ->with(['categories', 'collections', 'variants'])
            ->get();
    }

    public function findByCollectionId(int $collectionId): Collection
    {
        return Product::whereHas('collections', function ($q) use ($collectionId) {
            $q->where('collections.id', $collectionId);
        })
            ->with(['categories', 'collections', 'variants'])
            ->get();
    }

    public function search(string $query, array $filters = []): Collection
    {
        $productsQuery = Product::query()
            ->where(function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                    ->orWhere('description', 'like', "%{$query}%");
            });

        if (isset($filters['category_ids'])) {
            $productsQuery->whereHas('categories', function ($q) use ($filters) {
                $q->whereIn('categories.id', $filters['category_ids']);
            });
        }

        return $productsQuery
            ->with(['categories', 'collections', 'variants'])
            ->get();
    }

    public function save(Product $product): void
    {
        $product->save();
    }

    public function delete(Product $product): void
    {
        $product->delete();
    }

    public function getAllActive(): Collection
    {
        return Product::where('active', true)
            ->with(['categories', 'collections', 'variants'])
            ->orderBy('name')
            ->get();
    }

    public function create(array $data): Product
    {
        return Product::create($data);
    }

    public function update(int $id, array $data): Product
    {
        $product = Product::findOrFail($id);
        $product->update($data);

        return $product->fresh();
    }

    public function findByCategoryAndName(int $categoryId, string $name): ?Product
    {
        return Product::whereHas('categories', function ($q) use ($categoryId) {
            $q->where('categories.id', $categoryId);
        })
            ->where('name', $name)
            ->first();
    }

    public function findOrCreate(array $searchCriteria, array $createData): Product
    {
        return Product::firstOrCreate($searchCriteria, $createData);
    }
}
