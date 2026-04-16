<?php

declare(strict_types=1);

namespace Src\Infrastructure\Catalog\Repositories;

use Illuminate\Support\Collection as SupportCollection;
use Src\Domain\Catalog\Entities\Collection as CatalogCollection;
use Src\Domain\Catalog\Enums\CollectionType;
use Src\Domain\Catalog\Repositories\CollectionRepositoryInterface;

final class EloquentCollectionRepository implements CollectionRepositoryInterface
{
    public function findById(int $id): ?CatalogCollection
    {
        return CatalogCollection::with(['products'])->find($id);
    }

    public function findBySlug(string $slug): ?CatalogCollection
    {
        return CatalogCollection::where('slug', $slug)->first();
    }

    public function findByType(CollectionType $type): SupportCollection
    {
        return CatalogCollection::where('type', $type)
            ->where('active', true)
            ->orderBy('sort')
            ->get();
    }

    public function getAllActive(): SupportCollection
    {
        return CatalogCollection::where('active', true)
            ->orderBy('sort')
            ->get();
    }

    public function getAllValid(?string $at = null): SupportCollection
    {
        return CatalogCollection::where('active', true)
            ->valid($at)
            ->orderBy('sort')
            ->get();
    }

    public function save(CatalogCollection $collection): void
    {
        $collection->save();
    }

    public function delete(CatalogCollection $collection): void
    {
        $collection->delete();
    }
}
