<?php

declare(strict_types=1);

namespace Src\Application\Maps\CommandHandlers;

use Src\Application\Maps\Commands\DeletePlannedRouteCommand;
use Src\Domain\Maps\Entities\PlannedRoute;

final readonly class DeletePlannedRouteHandler
{
    public function handle(DeletePlannedRouteCommand $command): void
    {
        $route = PlannedRoute::where('id', $command->routeId)
            ->where('user_id', $command->userId)
            ->firstOrFail();

        $route->delete(); // Cascading delete on stops via FK
    }
}
