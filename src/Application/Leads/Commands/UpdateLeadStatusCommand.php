<?php

declare(strict_types=1);

namespace Src\Application\Leads\Commands;

use Src\Domain\Leads\Enums\LeadStatus;

final readonly class UpdateLeadStatusCommand
{
    public function __construct(
        public int $leadId,
        public LeadStatus|string $status,
        public int $userId // User performing the action
    ) {}
}
