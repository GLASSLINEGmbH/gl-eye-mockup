<?php

declare(strict_types=1);

namespace Src\Application\Leads\Commands;

final readonly class AssignLeadToUsersCommand
{
    public function __construct(
        public int $leadId,
        public array $userIds, // Users to assign (usually just one, but kept flexible)
        public ?int $assignedByUserId
    ) {}
}
