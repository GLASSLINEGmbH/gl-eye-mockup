<?php

declare(strict_types=1);

namespace Src\Application\Leads\Commands;

use Src\Domain\Leads\Enums\LeadPriority;

final readonly class UpdateLeadPriorityCommand
{
    public function __construct(
        public int $leadId,
        public LeadPriority|string $priority,
        public int $userId
    ) {}
}
