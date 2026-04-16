<?php

declare(strict_types=1);

namespace Src\Infrastructure\Catalog\Repositories;

use Illuminate\Support\Collection;
use Src\Domain\Catalog\Entities\Category;
use Src\Domain\Catalog\Enums\CategoryType;
use Src\Domain\Catalog\Repositories\CategoryRepositoryInterface;

final class EloquentCategoryRepository implements CategoryRepositoryInterface
{
    public function findById(int $id): ?Category
    {
        return Category::with(['parent', 'children', 'products'])
            ->find($id);
    }

    public function findBySlug(string $slug): ?Category
    {
        return Category::where('slug', $slug)->first();
    }

    public function findByType(CategoryType $type): Collection
    {
        return Category::where('type', $type)
            ->where('active', true)
            ->orderBy('sort')
            ->get();
    }

    public function getAllActive(): Collection
    {
        return Category::where('active', true)
            ->orderBy('type')
            ->orderBy('sort')
            ->get();
    }

    public function save(Category $category): void
    {
        $category->save();
    }

    public function delete(Category $category): void
    {
        $category->delete();
    }
}
