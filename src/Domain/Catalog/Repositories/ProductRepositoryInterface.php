<?php

declare(strict_types=1);

namespace Src\Domain\Catalog\Repositories;

use Illuminate\Support\Collection;
use Src\Domain\Catalog\Entities\Product;

interface ProductRepositoryInterface
{
    public function findById(int $id): ?Product;

    public function findBySlug(string $slug): ?Product;

    public function findByCategoryIds(array $categoryIds): Collection;

    public function findByCollectionId(int $collectionId): Collection;

    public function search(string $query, array $filters = []): Collection;

    public function save(Product $product): void;

    public function delete(Product $product): void;

    public function getAllActive(): Collection;

    public function create(array $data): Product;

    public function update(int $id, array $data): Product;

    public function findByCategoryAndName(int $categoryId, string $name): ?Product;

    public function findOrCreate(array $searchCriteria, array $createData): Product;
}
