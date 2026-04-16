<?php

declare(strict_types=1);

namespace Src\Presentation\AnalyticsManagement\Controllers;

use Illuminate\Http\JsonResponse;
use Src\Application\Maps\Queries\GetMapsAnalyticsQuery;
use Src\Application\Maps\QueryHandlers\GetMapsAnalyticsHandler;
use Src\Domain\Analytics\ValueObjects\DateRange;
use Src\Presentation\AnalyticsManagement\Requests\AnalyticsRequest;
use Src\Presentation\AnalyticsManagement\Resources\MapsAnalyticsResource;

final class MapsAnalyticsController
{
    public function __construct(
        private readonly GetMapsAnalyticsHandler $mapsAnalyticsHandler
    ) {}

    /**
     * Get Maps analytics data
     */
    public function index(AnalyticsRequest $request): JsonResponse
    {
        $dateRange = $this->getDateRangeFromRequest($request);

        $query = new GetMapsAnalyticsQuery(
            dateRange: $dateRange,
            userId: $request->input('user_id'),
            workspaceId: $request->user()->workspace_id
        );

        $data = $this->mapsAnalyticsHandler->handle($query);

        return response()->json(
            MapsAnalyticsResource::make($data)->resolve()
        );
    }

    /**
     * Get individual seller performance details
     */
    public function sellerDetail(AnalyticsRequest $request, int $userId): JsonResponse
    {
        $dateRange = $this->getDateRangeFromRequest($request);

        $query = new GetMapsAnalyticsQuery(
            dateRange: $dateRange,
            userId: $userId,
            workspaceId: $request->user()->workspace_id
        );

        $data = $this->mapsAnalyticsHandler->handle($query);

        return response()->json(
            MapsAnalyticsResource::make($data)->resolve()
        );
    }

    /**
     * Export analytics data (future implementation)
     */
    public function exportData(AnalyticsRequest $request): JsonResponse
    {
        // TODO: Implement CSV/PDF export
        return response()->json(['message' => 'Export functionality coming soon']);
    }

    /**
     * Get date range from request or use default (last 7 days)
     */
    private function getDateRangeFromRequest(AnalyticsRequest $request): DateRange
    {
        if ($request->has('start') && $request->has('end')) {
            return DateRange::fromDates(
                $request->input('start'),
                $request->input('end')
            );
        }

        if ($request->has('preset')) {
            return DateRange::fromPreset($request->input('preset'));
        }

        return DateRange::last30Days();
    }
}
