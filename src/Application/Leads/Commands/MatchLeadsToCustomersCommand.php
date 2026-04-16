<?php

declare(strict_types=1);

namespace Src\Application\Leads\Commands;

use Spatie\LaravelData\Data;

final class MatchLeadsToCustomersCommand extends Data
{
    public function __construct(
        public int $workspaceId
    ) {}
}
