<?php

declare(strict_types=1);

namespace Src\Application\Offers\Queries;

use Src\Domain\Analytics\ValueObjects\DateRange;

final readonly class GetOffersAnalyticsQuery
{
    public function __construct(
        public DateRange $dateRange,
        public ?int $userId = null,
        public ?int $workspaceId = null
    ) {}
}
