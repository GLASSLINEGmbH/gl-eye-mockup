<?php

declare(strict_types=1);

namespace Src\Application\Offers\Services;

use Illuminate\Support\Collection;
use Src\Domain\Analytics\ValueObjects\DateRange;
use Src\Domain\Analytics\ValueObjects\KpiCard;
use Src\Domain\Offer\Enums\OfferSalesStage;
use Src\Domain\Offer\Repositories\OfferRepositoryInterface;

final readonly class OffersAnalyticsService
{
    public function __construct(
        private OfferRepositoryInterface $offerRepository
    ) {}

    /**
     * Get KPI cards for Offers analytics
     *
     * @return array<int, array<string, mixed>>
     */
    public function getKpiCards(DateRange $dateRange, ?int $userId = null, ?int $workspaceId = null): array
    {
        $summary = $this->offerRepository->getAnalyticsSummary($dateRange, $workspaceId, $userId);
        $previousPeriod = $dateRange->getPreviousPeriod();
        $previousSummary = $this->offerRepository->getAnalyticsSummary($previousPeriod, $workspaceId, $userId);

        // Calculate changes
        $totalChange = $this->calculatePercentageChange(
            (float) ($previousSummary['total_offers'] ?? 0),
            (float) ($summary['total_offers'] ?? 0)
        );

        $sentChange = $this->calculatePercentageChange(
            (float) ($previousSummary['sent_offers'] ?? 0),
            (float) ($summary['sent_offers'] ?? 0)
        );

        $viewedChange = $this->calculatePercentageChange(
            (float) ($previousSummary['viewed_offers'] ?? 0),
            (float) ($summary['viewed_offers'] ?? 0)
        );

        $acceptedChange = $this->calculatePercentageChange(
            (float) ($previousSummary['accepted_offers'] ?? 0),
            (float) ($summary['accepted_offers'] ?? 0)
        );

        $revenueChange = $this->calculatePercentageChange(
            (float) ($previousSummary['total_revenue'] ?? 0),
            (float) ($summary['total_revenue'] ?? 0)
        );

        // Calculate conversion rate (Accepted / Sent)
        $sentOffers = (float) ($summary['sent_offers'] ?? 0);
        $acceptedOffers = (float) ($summary['accepted_offers'] ?? 0);

        $conversionRate = $sentOffers > 0
            ? round(($acceptedOffers / $sentOffers) * 100, 1)
            : 0;

        return [
            (new KpiCard(
                label: 'analytics.offers.kpis.totalOffers',
                value: $summary['total_offers'] ?? 0,
                trend: $this->getTrend($totalChange),
                trendValue: $this->formatTrendValue($totalChange),
                icon: 'file-text'
            ))->toArray(),
            (new KpiCard(
                label: 'analytics.offers.kpis.offersSent',
                value: $summary['sent_offers'] ?? 0,
                trend: $this->getTrend($sentChange),
                trendValue: $this->formatTrendValue($sentChange),
                icon: 'send'
            ))->toArray(),
            (new KpiCard(
                label: 'analytics.offers.kpis.offersViewed',
                value: $summary['viewed_offers'] ?? 0,
                trend: $this->getTrend($viewedChange),
                trendValue: $this->formatTrendValue($viewedChange),
                icon: 'eye'
            ))->toArray(),
            (new KpiCard(
                label: 'analytics.offers.kpis.offersAccepted',
                value: $summary['accepted_offers'] ?? 0,
                trend: $this->getTrend($acceptedChange),
                trendValue: $this->formatTrendValue($acceptedChange),
                icon: 'check-circle'
            ))->toArray(),
            (new KpiCard(
                label: 'analytics.offers.kpis.totalRevenue',
                value: '€'.number_format((float) ($summary['total_revenue'] ?? 0), 0, ',', '.'),
                trend: $this->getTrend($revenueChange),
                trendValue: $this->formatTrendValue($revenueChange),
                icon: 'euro'
            ))->toArray(),
            (new KpiCard(
                label: 'analytics.offers.kpis.avgValue',
                value: '€'.number_format((float) ($summary['avg_value'] ?? 0), 0, ',', '.'),
                trend: 'neutral',
                trendValue: '',
                icon: 'trending-up'
            ))->toArray(),
            (new KpiCard(
                label: 'analytics.offers.kpis.conversionRate',
                value: $conversionRate.'%',
                trend: 'neutral',
                trendValue: '',
                icon: 'target'
            ))->toArray(),
        ];
    }

    /**
     * Get chart data for Offers analytics
     *
     * @return array<string, mixed>
     */
    public function getChartData(DateRange $dateRange, ?int $userId = null, ?int $workspaceId = null): array
    {
        $trend = $this->offerRepository->getOffersTrend($dateRange, $workspaceId, $userId);
        $statusDist = $this->offerRepository->getStatusDistribution($dateRange, $workspaceId, $userId);

        return [
            'offersTrend' => $this->formatTrendData($trend),
            'statusDistribution' => $statusDist->map(function ($item) {
                $stage = $item->sales_stage instanceof OfferSalesStage
                    ? $item->sales_stage
                    : OfferSalesStage::from($item->sales_stage);

                return [
                    'salesStage' => $stage->value,
                    'count' => $item->count,
                    'totalValue' => (float) ($item->total_value ?? 0),
                    'label' => $stage->label(),
                    'percentage' => $stage->percentage(),
                    'sortOrder' => $stage->sortOrder(),
                ];
            })->toArray(),
            'conversionFunnel' => $this->buildConversionFunnel($dateRange, $workspaceId, $userId),
            'revenueTrend' => $this->formatRevenueTrend($trend),
        ];
    }

    /**
     * Get table data for Offers analytics
     *
     * @return array<string, mixed>
     */
    public function getTableData(DateRange $dateRange, ?int $userId = null, ?int $workspaceId = null): array
    {
        $topPerformers = $this->offerRepository->getTopPerformers($dateRange, $workspaceId, $userId);
        $recentOffers = $this->offerRepository->getRecentOffers($workspaceId, 20, $userId);

        return [
            'topPerformers' => $topPerformers->map(fn ($performer) => [
                'userId' => $performer->user_id,
                'userName' => $performer->user_name,
                'offerCount' => $performer->offer_count,
                'acceptedCount' => $performer->accepted_count,
                'totalRevenue' => $performer->total_revenue,
                'winRate' => $performer->offer_count > 0
                    ? round(($performer->accepted_count / $performer->offer_count) * 100, 1)
                    : 0,
            ])->toArray(),
            'recentOffers' => $recentOffers->map(fn ($offer) => [
                'id' => $offer->id,
                'offerNo' => $offer->offer_no,
                'customerName' => $offer->customer?->display_name ?? 'N/A',
                'status' => $offer->status->value,
                'statusLabel' => $offer->status->label(),
                'salesStage' => $offer->sales_stage?->value,
                'salesStageLabel' => $offer->sales_stage?->label(),
                'salesStagePercentage' => $offer->sales_stage?->percentage(),
                'total' => $offer->total,
                'createdAt' => $offer->created_at->format('Y-m-d'),
            ])->toArray(),
        ];
    }

    private function formatTrendData(Collection $trend): array
    {
        $grouped = $trend->groupBy('date');

        return $grouped->map(function ($items, $date) {
            $statuses = $items->mapWithKeys(function ($item) {
                $statusKey = $item->status instanceof \BackedEnum ? $item->status->value : (string) $item->status;

                return [$statusKey => $item->count];
            })->toArray();

            $writtenOrders = $items->filter(function ($item) {
                $salesStageValue = $item->sales_stage instanceof \BackedEnum ? $item->sales_stage->value : $item->sales_stage;

                return $salesStageValue === OfferSalesStage::WrittenOrderReceived->value;
            })->sum('count');

            return [
                'date' => $date,
                'created' => (int) array_sum($statuses),
                'sent' => (int) ($statuses['sent'] ?? 0),
                'writtenOrderReceived' => (int) $writtenOrders,
            ];
        })->values()->toArray();
    }

    private function formatRevenueTrend(Collection $trend): array
    {
        $grouped = $trend->groupBy('date');

        return $grouped->map(function ($items, $date) {
            $revenue = $items->filter(function ($item) {
                $salesStageValue = $item->sales_stage instanceof \BackedEnum ? $item->sales_stage->value : $item->sales_stage;

                return $salesStageValue === OfferSalesStage::WrittenOrderReceived->value;
            })->sum('total_value');

            return [
                'date' => $date,
                'revenue' => (float) $revenue,
            ];
        })->values()->toArray();
    }

    private function buildConversionFunnel(DateRange $dateRange, ?int $workspaceId, ?int $userId = null): array
    {
        $summary = $this->offerRepository->getAnalyticsSummary($dateRange, $workspaceId, $userId);

        return [
            ['stage' => 'Created', 'count' => (int) ($summary['total_offers'] ?? 0)],
            ['stage' => 'Sent', 'count' => (int) ($summary['sent_offers'] ?? 0)],
            ['stage' => 'Viewed', 'count' => (int) ($summary['viewed_offers'] ?? 0)],
            ['stage' => 'Written order received', 'count' => (int) ($summary['accepted_offers'] ?? 0)],
        ];
    }

    private function calculatePercentageChange(float $previous, float $current): float
    {
        if ($previous == 0) {
            return $current > 0 ? 100 : 0;
        }

        return round((($current - $previous) / $previous) * 100, 1);
    }

    private function getTrend(float $change): string
    {
        if ($change > 0) {
            return 'up';
        }
        if ($change < 0) {
            return 'down';
        }

        return 'neutral';
    }

    private function formatTrendValue(float $change): string
    {
        if ($change == 0) {
            return '';
        }

        return ($change > 0 ? '+' : '').$change.'%';
    }
}
