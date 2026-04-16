<?php

declare(strict_types=1);

namespace Src\Infrastructure\Analytics\Repositories;

use Src\Domain\Analytics\Repositories\AnalyticsRepositoryInterface;
use Src\Domain\Analytics\ValueObjects\DateRange;

class EloquentAnalyticsRepository implements AnalyticsRepositoryInterface
{
    /**
     * Get aggregated metrics for a date range
     *
     * @return array<string, mixed>
     */
    public function getAggregatedMetrics(DateRange $dateRange, ?int $workspaceId = null): array
    {
        // Base implementation - can be extended by specific domain repositories
        return [];
    }
}
