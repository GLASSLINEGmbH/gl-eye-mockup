<?php

declare(strict_types=1);

namespace Src\Domain\Maps\Repositories;

use Illuminate\Support\Collection;
use Src\Domain\Analytics\ValueObjects\DateRange;

interface MapAnalyticsRepositoryInterface
{
    /**
     * Get seller performance metrics for a date range
     *
     * @return Collection<int, array<string, mixed>>
     */
    public function getSellerPerformanceMetrics(DateRange $range, ?int $userId = null, ?int $workspaceId = null, ?bool $isExternal = null, ?int $industryId = null): Collection;

    /**
     * Get visit trends over time
     *
     * @return array<int, array{date: string, visits: int}>
     */
    public function getVisitTrends(DateRange $range, ?int $userId = null, ?int $workspaceId = null, ?int $industryId = null): array;

    /**
     * Get unvisited locations (customers/leads with no recent visits)
     *
     * @return Collection<int, array<string, mixed>>
     */
    public function getUnvisitedLocations(int $workspaceId, int $daysSinceLastVisit = 90): Collection;

    /**
     * Get visit type distribution
     *
     * @return array<int, array{type: string, count: int, percentage: float}>
     */
    public function getVisitTypeDistribution(DateRange $range, ?int $userId = null, ?int $workspaceId = null, ?int $industryId = null): array;

    /**
     * Get industry distribution
     *
     * @return array<int, array{industry: string, count: int, percentage: float}>
     */
    public function getIndustryDistribution(DateRange $range, ?int $userId = null, ?int $workspaceId = null, ?int $industryId = null): array;

    /**
     * Get conversion metrics (leads to customers)
     *
     * @return array{totalLeads: int, convertedLeads: int, conversionRate: float}
     */
    public function getConversionMetrics(DateRange $range, ?int $userId = null, ?int $workspaceId = null, ?int $industryId = null): array;

    /**
     * Get Sample ROI metrics (box distribution vs conversion)
     */
    public function getBoxRoiMetrics(DateRange $range, ?int $userId = null, ?int $workspaceId = null, ?int $industryId = null): array;

    /**
     * Get industry revenue vs engagement metrics
     */
    public function getIndustryRevenueEngagement(DateRange $range, ?int $userId = null, ?int $workspaceId = null, ?int $industryId = null): array;

    /**
     * Get conversion velocity (avg days to convert)
     */
    public function getConversionVelocity(DateRange $range, ?int $userId = null, ?int $workspaceId = null, ?int $industryId = null): array;

    /**
     * Get coordinates and intensity for heatmap
     *
     * @return array<int, array{lat: float, lng: float, intensity: float}>
     */
    public function getVisitCoordinates(DateRange $range, ?int $userId = null, ?int $workspaceId = null, ?int $industryId = null): array;

    /**
     * Get high-value accounts that haven't been visited recently
     */
    public function getNeglectedHighValueAccounts(int $workspaceId, float $minRevenue = 1000, int $daysSinceVisit = 90): Collection;

    /**
     * Get comprehensive seller activity data
     *
     * @return array{
     *     stats: array{total_visits: int, weekly_visits: int, monthly_visits: int, unique_customers: int, unique_leads: int},
     *     recent_visits: Collection,
     *     visit_types_breakdown: array,
     *     top_customers: Collection,
     *     top_leads: Collection
     * }
     */
    public function getSellerActivity(int $workspaceId, int $userId, int $page = 1, int $perPage = 20, ?DateRange $dateRange = null): array;

    /**
     * Get comprehensive global activity data (filtered by internal/external)
     */
    public function getGlobalActivity(int $workspaceId, bool $isExternal, int $page = 1, int $perPage = 20, ?DateRange $dateRange = null): array;
}
