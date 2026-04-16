<?php

declare(strict_types=1);

namespace Src\Application\Leads\Commands;

final readonly class DeleteLeadNoteCommand
{
    public function __construct(
        public int $noteId,
        public int $workspaceId,
        public int $userId
    ) {}
}
