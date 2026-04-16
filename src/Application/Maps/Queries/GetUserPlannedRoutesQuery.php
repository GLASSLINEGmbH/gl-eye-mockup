<?php

declare(strict_types=1);

namespace Src\Application\Maps\Queries;

final readonly class GetUserPlannedRoutesQuery
{
    public function __construct(
        public int $userId,
        public int $workspaceId,
    ) {}
}
