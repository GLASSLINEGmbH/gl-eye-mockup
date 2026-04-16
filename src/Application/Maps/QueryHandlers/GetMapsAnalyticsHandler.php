<?php

declare(strict_types=1);

namespace Src\Application\Maps\QueryHandlers;

use Src\Application\Maps\Queries\GetMapsAnalyticsQuery;
use Src\Application\Maps\Services\MapsAnalyticsService;

final readonly class GetMapsAnalyticsHandler
{
    public function __construct(
        private MapsAnalyticsService $mapsAnalyticsService
    ) {}

    /**
     * Handle the query and return Maps analytics data
     *
     * @return array<string, mixed>
     */
    public function handle(GetMapsAnalyticsQuery $query): array
    {
        return [
            'kpiCards' => $this->mapsAnalyticsService->getKpiCards($query->dateRange, $query->userId, $query->workspaceId, $query->industryId),
            'chartData' => $this->mapsAnalyticsService->getChartData($query->dateRange, $query->userId, $query->workspaceId, $query->industryId),
            'tableData' => $this->mapsAnalyticsService->getTableData($query->dateRange, $query->userId, $query->workspaceId, $query->industryId),
            'mapData' => $this->mapsAnalyticsService->getVisitHeatmapData($query->dateRange, $query->userId, $query->workspaceId, $query->industryId),
        ];
    }
}
