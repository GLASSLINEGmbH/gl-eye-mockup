<?php

declare(strict_types=1);

namespace Src\Application\Leads\Commands;

final readonly class BlockLeadCommand
{
    public function __construct(
        public int $leadId,
        public int $userId
    ) {}
}
