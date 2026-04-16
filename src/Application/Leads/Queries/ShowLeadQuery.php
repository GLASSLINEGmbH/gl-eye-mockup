<?php

declare(strict_types=1);

namespace Src\Application\Leads\Queries;

final readonly class ShowLeadQuery
{
    public function __construct(
        public int $leadId,
        public int $workspaceId,
        public bool $showAllWorkspaces = false,
    ) {}
}
