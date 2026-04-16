<?php

declare(strict_types=1);

namespace Src\Domain\Analytics\Contracts;

use Src\Domain\Analytics\ValueObjects\DateRange;

interface AnalyticsContract
{
    /**
     * Get KPI cards for the analytics dashboard
     *
     * @return array<int, array{label: string, value: int|float|string, trend: string, trendValue: string, icon: string}>
     */
    public function getKpiCards(DateRange $dateRange): array;

    /**
     * Get chart data for visualizations
     *
     * @return array<string, mixed>
     */
    public function getChartData(DateRange $dateRange): array;

    /**
     * Get table data for listings
     *
     * @return array<string, mixed>
     */
    public function getTableData(DateRange $dateRange): array;
}
