<?php

declare(strict_types=1);

namespace Src\Application\Leads\Queries;

readonly class GetLeadsDashboardDataQuery
{
    public function __construct(
        public int $workspaceId,
        public int $userId,
        public bool $showAllWorkspaces = false,
    ) {}
}
