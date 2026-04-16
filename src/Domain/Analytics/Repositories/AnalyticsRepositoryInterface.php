<?php

declare(strict_types=1);

namespace Src\Domain\Analytics\Repositories;

use Src\Domain\Analytics\ValueObjects\DateRange;

interface AnalyticsRepositoryInterface
{
    /**
     * Get aggregated metrics for a date range
     *
     * @return array<string, mixed>
     */
    public function getAggregatedMetrics(DateRange $dateRange, ?int $workspaceId = null): array;
}
