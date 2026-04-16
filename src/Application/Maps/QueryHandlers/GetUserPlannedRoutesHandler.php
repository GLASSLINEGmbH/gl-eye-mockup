<?php

declare(strict_types=1);

namespace Src\Application\Maps\QueryHandlers;

use Illuminate\Support\Collection;
use Src\Application\Maps\Queries\GetUserPlannedRoutesQuery;
use Src\Domain\Maps\Entities\PlannedRoute;

final readonly class GetUserPlannedRoutesHandler
{
    /**
     * @return Collection<int, PlannedRoute>
     */
    public function handle(GetUserPlannedRoutesQuery $query): Collection
    {
        return PlannedRoute::where('user_id', $query->userId)
            ->where('workspace_id', $query->workspaceId)
            ->withCount('stops')
            ->orderByDesc('updated_at')
            ->get();
    }
}
