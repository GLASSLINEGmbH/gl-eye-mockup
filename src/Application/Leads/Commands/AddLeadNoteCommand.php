<?php

declare(strict_types=1);

namespace Src\Application\Leads\Commands;

final readonly class AddLeadNoteCommand
{
    public function __construct(
        public int $leadId,
        public string $note,
        public int $userId
    ) {}
}
