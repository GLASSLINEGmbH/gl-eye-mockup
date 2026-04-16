<?php

declare(strict_types=1);

namespace Src\Application\Maps\Queries;

use Src\Domain\Maps\ValueObjects\MapBounds;
use Src\Domain\Shared\ValueObjects\WorkspaceId;

final readonly class GetMapDataQuery
{
    public function __construct(
        public WorkspaceId $workspaceId,
        public ?int $limit = null,
        public ?int $offset = null,
        public bool $isLite = false,
        public ?int $restrictCustomersToUserId = null,
        public ?int $restrictLeadsToUserId = null,
    ) {}
}
