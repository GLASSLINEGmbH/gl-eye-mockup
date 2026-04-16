<?php

declare(strict_types=1);

namespace Src\Infrastructure\CustomProduct\Repositories;

use Illuminate\Support\Collection;
use Src\Domain\CustomProduct\Entities\CustomProduct;
use Src\Domain\CustomProduct\Repositories\CustomProductRepositoryInterface;

final class EloquentCustomProductRepository implements CustomProductRepositoryInterface
{
    public function findById(int $id): ?CustomProduct
    {
        return CustomProduct::find($id);
    }

    public function findBySkuAndWorkspace(string $sku, int $workspaceId): ?CustomProduct
    {
        return CustomProduct::withoutGlobalScopes()
            ->where('workspace_id', $workspaceId)
            ->where('sku', $sku)
            ->first();
    }

    public function findActiveByWorkspace(int $workspaceId): Collection
    {
        return CustomProduct::withoutGlobalScopes()
            ->where('workspace_id', $workspaceId)
            ->active()
            ->with('uom')
            ->orderBy('name')
            ->get();
    }

    public function save(CustomProduct $customProduct): void
    {
        $customProduct->save();
    }

    public function delete(CustomProduct $customProduct): void
    {
        $customProduct->delete();
    }
}
