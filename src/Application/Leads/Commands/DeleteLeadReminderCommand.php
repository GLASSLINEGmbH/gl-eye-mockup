<?php

declare(strict_types=1);

namespace Src\Application\Leads\Commands;

final readonly class DeleteLeadReminderCommand
{
    public function __construct(
        public int $reminderId,
        public int $workspaceId,
        public int $userId
    ) {}
}
