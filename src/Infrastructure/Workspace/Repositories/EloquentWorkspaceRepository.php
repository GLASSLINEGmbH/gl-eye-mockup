<?php

declare(strict_types=1);

namespace Src\Infrastructure\Workspace\Repositories;

use Illuminate\Support\Collection;
use Src\Domain\Workspace\Entities\Workspace;
use Src\Domain\Workspace\Repositories\WorkspaceRepositoryInterface;

class EloquentWorkspaceRepository implements WorkspaceRepositoryInterface
{
    public function all(): Collection
    {
        return Workspace::with(['country.currency'])
            ->where('is_active', true)
            ->orderBy('name')
            ->get();
    }

    public function find(int $id): ?Workspace
    {
        return Workspace::with(['country.currency'])
            ->find($id);
    }
}
