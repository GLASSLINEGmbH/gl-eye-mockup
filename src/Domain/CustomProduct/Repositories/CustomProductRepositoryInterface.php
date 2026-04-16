<?php

declare(strict_types=1);

namespace Src\Domain\CustomProduct\Repositories;

use Illuminate\Support\Collection;
use Src\Domain\CustomProduct\Entities\CustomProduct;

interface CustomProductRepositoryInterface
{
    /**
     * Find custom product by ID.
     */
    public function findById(int $id): ?CustomProduct;

    /**
     * Find custom product by SKU within a workspace.
     */
    public function findBySkuAndWorkspace(string $sku, int $workspaceId): ?CustomProduct;

    /**
     * Get all active custom products for a workspace.
     */
    public function findActiveByWorkspace(int $workspaceId): Collection;

    /**
     * Save a custom product (create or update).
     */
    public function save(CustomProduct $customProduct): void;

    /**
     * Delete a custom product.
     */
    public function delete(CustomProduct $customProduct): void;
}
