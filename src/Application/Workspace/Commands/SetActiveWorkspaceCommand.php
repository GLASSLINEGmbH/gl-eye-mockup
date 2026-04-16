<?php

declare(strict_types=1);

namespace Src\Application\Workspace\Commands;

use Src\Application\Bus\Command;

final readonly class SetActiveWorkspaceCommand extends Command
{
    public function __construct(
        public int $workspaceId,
        public int $userId
    ) {}
}
