<?php

declare(strict_types=1);

namespace Src\Application\Maps\Services;

use Illuminate\Support\Collection;
use Src\Domain\Analytics\Contracts\AnalyticsContract;
use Src\Domain\Analytics\ValueObjects\DateRange;
use Src\Domain\Analytics\ValueObjects\KpiCard;
use Src\Domain\Maps\Entities\SellerPerformance;
use Src\Domain\Maps\Repositories\MapAnalyticsRepositoryInterface;

final readonly class MapsAnalyticsService implements AnalyticsContract
{
    public function __construct(
        private MapAnalyticsRepositoryInterface $mapAnalyticsRepository
    ) {}

    /**
     * Get KPI cards for Maps analytics
     *
     * @return array<int, array<string, mixed>>
     */
    public function getKpiCards(DateRange $dateRange, ?int $userId = null, ?int $workspaceId = null, ?int $industryId = null): array
    {
        $performance = $this->calculateSellerPerformance($dateRange, $userId, $workspaceId, null, $industryId);
        $conversion = $this->mapAnalyticsRepository->getConversionMetrics($dateRange, $userId, $workspaceId, $industryId);

        $totalVisits = $performance->sum('totalVisits');
        $activeSellers = $performance->count();
        $avgVisitsPerSeller = $activeSellers > 0 ? $totalVisits / $activeSellers : 0;
        $totalBoxes = $performance->sum('boxesDistributed');
        $avgCoverage = $performance->avg('territoryCoverage') ?? 0;

        return [
            (new KpiCard(
                label: 'analytics.maps.kpis.totalVisits',
                value: $totalVisits,
                trend: 'neutral',
                trendValue: '',
                icon: 'map-pin'
            ))->toArray(),
            (new KpiCard(
                label: 'analytics.maps.kpis.activeSellers',
                value: $activeSellers,
                trend: 'neutral',
                trendValue: '',
                icon: 'users'
            ))->toArray(),
            (new KpiCard(
                label: 'analytics.maps.kpis.avgVisitsPerSeller',
                value: round($avgVisitsPerSeller, 1),
                trend: 'neutral',
                trendValue: '',
                icon: 'trending-up'
            ))->toArray(),
            (new KpiCard(
                label: 'analytics.maps.kpis.territoryCoverage',
                value: round($avgCoverage, 1).'%',
                trend: 'neutral',
                trendValue: '',
                icon: 'map'
            ))->toArray(),
            (new KpiCard(
                label: 'analytics.maps.kpis.boxesDistributed',
                value: $totalBoxes,
                trend: 'neutral',
                trendValue: '',
                icon: 'package'
            ))->toArray(),
            (new KpiCard(
                label: 'analytics.maps.kpis.conversionRate',
                value: round($conversion['conversionRate'], 1).'%',
                trend: 'neutral',
                trendValue: '',
                icon: 'arrow-up-circle'
            ))->toArray(),
            (new KpiCard(
                label: 'analytics.maps.kpis.conversionVelocity',
                value: __('common.days', ['count' => $this->mapAnalyticsRepository->getConversionVelocity($dateRange, $userId, $workspaceId)['avgDays']]),
                trend: 'neutral',
                trendValue: '',
                icon: 'zap'
            ))->toArray(),
        ];
    }

    /**
     * Get chart data for Maps analytics
     *
     * @return array<string, mixed>
     */
    public function getChartData(DateRange $dateRange, ?int $userId = null, ?int $workspaceId = null, ?int $industryId = null): array
    {
        return [
            'visitTrends' => $this->mapAnalyticsRepository->getVisitTrends($dateRange, $userId, $workspaceId, $industryId),
            'visitTypeDistribution' => $this->mapAnalyticsRepository->getVisitTypeDistribution($dateRange, $userId, $workspaceId, $industryId),
            'industryBreakdown' => $this->mapAnalyticsRepository->getIndustryDistribution($dateRange, $userId, $workspaceId, $industryId),
            'boxRoi' => $this->mapAnalyticsRepository->getBoxRoiMetrics($dateRange, $userId, $workspaceId, $industryId),
            'industryEngagement' => $this->mapAnalyticsRepository->getIndustryRevenueEngagement($dateRange, $userId, $workspaceId, $industryId),
        ];
    }

    /**
     * Get table data for Maps analytics (seller leaderboards)
     *
     * @return array<string, mixed>
     */
    public function getTableData(DateRange $dateRange, ?int $userId = null, ?int $workspaceId = null, ?int $industryId = null): array
    {
        $mapPerformance = fn (Collection $performance) => $performance->map(fn ($seller) => [
            'userId' => $seller['userId'],
            'userName' => $seller['userName'],
            'totalVisits' => $seller['totalVisits'],
            'uniqueLocations' => $seller['uniqueLocations'],
            'boxesDistributed' => $seller['boxesDistributed'],
            'noteCompletionRate' => $seller['noteCompletionRate'],
            'customerVisits' => $seller['customerVisits'],
            'leadVisits' => $seller['leadVisits'],
            'onSiteVisits' => $seller['onSiteVisits'],
            'telephoneCalls' => $seller['telephoneCalls'],
            'emailInteractions' => $seller['emailInteractions'],
            'onlineMeetings' => $seller['onlineMeetings'],
            'otherInteractions' => $seller['otherInteractions'],
            'visitFrequency' => $seller['visitFrequency'],
            'conversionRate' => $seller['conversionRate'],
            'lastVisitDate' => $seller['lastVisitDate'],
            'territoryCoverage' => $seller['territoryCoverage'],
            'participatedVisits' => $seller['participatedVisits'],
        ])->values()->all();

        // Internal leaderboard (is_external = false)
        $internalPerformance = $this->calculateSellerPerformance($dateRange, $userId, $workspaceId, false, $industryId);

        // External leaderboard (is_external = true)
        $externalPerformance = $this->calculateSellerPerformance($dateRange, $userId, $workspaceId, true, $industryId);
        if ($externalPerformance->isEmpty() && $workspaceId !== null) {
            $externalPerformance = $this->calculateSellerPerformance($dateRange, $userId, null, true, $industryId);
        }
        if ($externalPerformance->isEmpty() && $userId !== null) {
            $externalPerformance = $this->calculateSellerPerformance($dateRange, null, $workspaceId, true, $industryId);
        }
        if ($externalPerformance->isEmpty() && ($workspaceId !== null || $userId !== null)) {
            $externalPerformance = $this->calculateSellerPerformance($dateRange, null, null, true, $industryId);
        }

        return [
            'internalLeaderboard' => $mapPerformance($internalPerformance),
            'externalLeaderboard' => $mapPerformance($externalPerformance),
            // Keep legacy leaderboard for backwards compatibility
            'leaderboard' => $mapPerformance($this->calculateSellerPerformance($dateRange, $userId, $workspaceId, null, $industryId)),
            'neglectedAccounts' => $workspaceId ? $this->mapAnalyticsRepository->getNeglectedHighValueAccounts($workspaceId)->toArray() : [],
        ];
    }

    /**
     * Calculate seller performance metrics
     *
     * @return Collection<int, array<string, mixed>>
     */
    public function calculateSellerPerformance(DateRange $dateRange, ?int $userId = null, ?int $workspaceId = null, ?bool $isExternal = null, ?int $industryId = null): Collection
    {
        $rawData = $this->mapAnalyticsRepository->getSellerPerformanceMetrics($dateRange, $userId, $workspaceId, $isExternal, $industryId);

        return $rawData->map(function ($data) use ($dateRange) {
            $seller = new SellerPerformance(
                userId: (int) $data->user_id,
                userName: (string) $data->user_name,
                totalVisits: (int) $data->total_visits,
                uniqueLocationsVisited: (int) $data->unique_locations,
                boxesDistributed: (int) $data->boxes_distributed,
                noteCompletionRate: (float) $data->note_completion_rate,
                customerVisits: (int) $data->customer_visits,
                leadVisits: (int) $data->lead_visits,
                onSiteVisits: (int) ($data->on_site_visits ?? 0),
                telephoneCalls: (int) ($data->telephone_calls ?? 0),
                emailInteractions: (int) ($data->email_interactions ?? 0),
                onlineMeetings: (int) ($data->online_meetings ?? 0),
                otherInteractions: (int) ($data->other_interactions ?? 0),
                visitFrequency: (int) $data->total_visits / max($dateRange->getDays(), 1),
                lastVisitDate: $data->last_visit_date ?? null,
                territoryCoveragePercentage: (float) $data->territory_coverage,
                participatedVisits: (int) ($data->participated_visits ?? 0)
            );

            return array_merge($seller->toArray(), [
                'conversionRate' => $seller->getConversionRate(),
            ]);
        });
    }

    /**
     * Get visit heatmap data for the performance map
     *
     * @return array<int, array<string, mixed>>
     */
    public function getVisitHeatmapData(DateRange $dateRange, ?int $userId = null, ?int $workspaceId = null, ?int $industryId = null): array
    {
        return $this->mapAnalyticsRepository->getVisitCoordinates($dateRange, $userId, $workspaceId, $industryId);
    }
}
