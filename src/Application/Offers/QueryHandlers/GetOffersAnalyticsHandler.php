<?php

declare(strict_types=1);

namespace Src\Application\Offers\QueryHandlers;

use Src\Application\Offers\Queries\GetOffersAnalyticsQuery;
use Src\Application\Offers\Services\OffersAnalyticsService;

final readonly class GetOffersAnalyticsHandler
{
    public function __construct(
        private OffersAnalyticsService $offersAnalyticsService
    ) {}

    /**
     * Handle the query and return Offers analytics data
     *
     * @return array<string, mixed>
     */
    public function handle(GetOffersAnalyticsQuery $query): array
    {
        $user = auth()->user();

        // If user cannot view all offers, restrict queries to their own data
        // We reuse the 'view-all' permission logic from OfferPolicy implicitly here
        // or strictly check if they lack the permission.
        $userId = $query->userId;

        if ($user && ! $user->can('offers.view-all') && ! $user->hasRole('Super Admin')) {
            $userId = $user->id;
        }

        return [
            'kpiCards' => $this->offersAnalyticsService->getKpiCards(
                $query->dateRange,
                $userId,
                $query->workspaceId
            ),
            'chartData' => $this->offersAnalyticsService->getChartData(
                $query->dateRange,
                $userId,
                $query->workspaceId
            ),
            'tableData' => $this->offersAnalyticsService->getTableData(
                $query->dateRange,
                $userId,
                $query->workspaceId
            ),
        ];
    }
}
