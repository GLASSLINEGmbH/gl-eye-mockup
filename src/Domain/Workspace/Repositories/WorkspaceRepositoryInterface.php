<?php

declare(strict_types=1);

namespace Src\Domain\Workspace\Repositories;

use Illuminate\Support\Collection;
use Src\Domain\Workspace\Entities\Workspace;

interface WorkspaceRepositoryInterface
{
    /**
     * Get all active workspaces.
     */
    public function all(): Collection;

    /**
     * Find a workspace by ID.
     */
    public function find(int $id): ?Workspace;
}
