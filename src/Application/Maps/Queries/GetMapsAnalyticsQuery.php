<?php

declare(strict_types=1);

namespace Src\Application\Maps\Queries;

use Src\Domain\Analytics\ValueObjects\DateRange;

final readonly class GetMapsAnalyticsQuery
{
    public function __construct(
        public DateRange $dateRange,
        public ?int $userId = null,
        public ?int $workspaceId = null,
        public ?int $industryId = null
    ) {}
}
