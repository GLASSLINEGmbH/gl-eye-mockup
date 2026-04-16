<?php

declare(strict_types=1);

namespace Src\Presentation\AnalyticsManagement\Controllers;

use Inertia\Inertia;
use Inertia\Response;
use Src\Application\Maps\Queries\GetMapsAnalyticsQuery;
use Src\Application\Maps\QueryHandlers\GetMapsAnalyticsHandler;
use Src\Application\Offers\Queries\GetOffersAnalyticsQuery;
use Src\Application\Offers\QueryHandlers\GetOffersAnalyticsHandler;
use Src\Domain\Analytics\ValueObjects\DateRange;
use Src\Domain\Users\Repositories\UserRepositoryInterface;
use Src\Presentation\AnalyticsManagement\Requests\AnalyticsRequest;

final class AnalyticsDashboardController
{
    public function __construct(
        private readonly GetMapsAnalyticsHandler $mapsAnalyticsHandler,
        private readonly GetOffersAnalyticsHandler $offersAnalyticsHandler,
        private readonly \Src\Application\Workspace\Services\WorkspaceService $workspaceService,
        private readonly UserRepositoryInterface $userRepository
    ) {}

    /**
     * Display the analytics dashboard
     */
    public function index(AnalyticsRequest $request): Response
    {
        $dateRange = $this->getDateRangeFromRequest($request);
        $activeWorkspace = $this->workspaceService->getActiveWorkspace();
        $workspaceId = $activeWorkspace?->id;

        // Also get Maps analytics data
        $mapsQuery = new GetMapsAnalyticsQuery(
            dateRange: $dateRange,
            userId: $request->integer('user_id') ?: null,
            workspaceId: $workspaceId,
            industryId: null
        );

        $mapsData = $this->mapsAnalyticsHandler->handle($mapsQuery);

        // Get Offers analytics data
        $offersQuery = new GetOffersAnalyticsQuery(
            dateRange: $dateRange,
            userId: $request->integer('user_id') ?: null,
            workspaceId: $workspaceId
        );

        $offersData = $this->offersAnalyticsHandler->handle($offersQuery);

        return Inertia::render('Dashboard', [
            'mapsData' => $mapsData,
            'offersData' => $offersData,
            'dateRange' => $dateRange->toArray(),
            'sellers' => $this->userRepository->getSellers(),
            'filters' => [
                'start' => $dateRange->start->toDateString(),
                'end' => $dateRange->end->toDateString(),
                'user_id' => $request->input('user_id'),
            ],
            'googleMapsApiKey' => config('services.google_maps.key'),
        ]);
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

        return DateRange::last30Days();
    }
}
