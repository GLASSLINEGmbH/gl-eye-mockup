<?php

declare(strict_types=1);

namespace Src\Domain\Catalog\Repositories;

use Illuminate\Support\Collection;
use Src\Domain\Catalog\Entities\Category;
use Src\Domain\Catalog\Enums\CategoryType;

interface CategoryRepositoryInterface
{
    public function findById(int $id): ?Category;

    public function findBySlug(string $slug): ?Category;

    public function findByType(CategoryType $type): Collection;

    public function getAllActive(): Collection;

    public function save(Category $category): void;

    public function delete(Category $category): void;
}
