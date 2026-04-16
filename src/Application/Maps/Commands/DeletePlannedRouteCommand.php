<?php

declare(strict_types=1);

namespace Src\Application\Maps\Commands;

final readonly class DeletePlannedRouteCommand
{
    public function __construct(
        public int $routeId,
        public int $userId,
    ) {}
}
