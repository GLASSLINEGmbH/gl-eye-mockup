<?php

declare(strict_types=1);

namespace Src\Application\Maps\Queries;

use Src\Domain\Shared\ValueObjects\WorkspaceId;

final readonly class GetSellerActivityQuery
{
    public function __construct(
        public WorkspaceId $workspaceId,
        public int $userId,
        public int $page = 1,
        public int $perPage = 20,
        public ?\Src\Domain\Analytics\ValueObjects\DateRange $dateRange = null,
    ) {}
}
