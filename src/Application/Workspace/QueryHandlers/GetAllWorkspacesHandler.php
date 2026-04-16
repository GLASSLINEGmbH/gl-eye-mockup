<?php

declare(strict_types=1);

namespace Src\Application\Workspace\QueryHandlers;

use Illuminate\Support\Collection;
use Src\Application\Bus\QueryHandler;
use Src\Application\Workspace\Queries\GetAllWorkspacesQuery;
use Src\Domain\Workspace\Repositories\WorkspaceRepositoryInterface;

class GetAllWorkspacesHandler implements QueryHandler
{
    public function __construct(
        private readonly WorkspaceRepositoryInterface $workspaceRepository
    ) {}

    public function handle(GetAllWorkspacesQuery $query): Collection
    {
        return $this->workspaceRepository->all();
    }
}
