<?php

declare(strict_types=1);

namespace Src\Application\Leads\Queries;

readonly class GetLeadStatsQuery
{
    public function __construct(
        public int $workspaceId,
        public bool $showAllWorkspaces = false,
    ) {}
}
