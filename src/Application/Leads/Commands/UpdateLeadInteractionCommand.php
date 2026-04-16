<?php

declare(strict_types=1);

namespace Src\Application\Leads\Commands;

final readonly class UpdateLeadInteractionCommand
{
    public function __construct(
        public int $leadId,
        public int $workspaceId,
        public bool $called,
        public bool $emailed
    ) {}
}
