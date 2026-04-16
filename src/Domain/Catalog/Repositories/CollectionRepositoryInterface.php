<?php

declare(strict_types=1);

namespace Src\Domain\Catalog\Repositories;

use Illuminate\Support\Collection as SupportCollection;
use Src\Domain\Catalog\Entities\Collection as CatalogCollection;
use Src\Domain\Catalog\Enums\CollectionType;

interface CollectionRepositoryInterface
{
    public function findById(int $id): ?CatalogCollection;

    public function findBySlug(string $slug): ?CatalogCollection;

    public function findByType(CollectionType $type): SupportCollection;

    public function getAllActive(): SupportCollection;

    public function getAllValid(?string $at = null): SupportCollection;

    public function save(CatalogCollection $collection): void;

    public function delete(CatalogCollection $collection): void;
}
