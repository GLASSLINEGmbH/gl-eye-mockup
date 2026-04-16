<?php

declare(strict_types=1);

namespace Src\Application\Maps\Queries;

use Src\Domain\Shared\ValueObjects\WorkspaceId;

final class GetMapInitialDataQuery
{
    public function __construct(
        public readonly WorkspaceId $workspaceId,
        public readonly ?int $restrictCustomersToUserId = null,
        public readonly ?int $restrictLeadsToUserId = null,
    ) {}
}
