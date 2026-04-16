<?php

declare(strict_types=1);

namespace Src\Application\Leads\Commands;

final readonly class CreateLeadReminderCommand
{
    public function __construct(
        public int $leadId,
        public int $workspaceId,
        public int $userId,
        public string $title,
        public string $remindAt,
        public int $notifyBeforeMinutes = 0,
        public ?string $note = null
    ) {}
}
