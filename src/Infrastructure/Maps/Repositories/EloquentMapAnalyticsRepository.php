<?php

declare(strict_types=1);

namespace Src\Infrastructure\Maps\Repositories;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Src\Domain\Analytics\ValueObjects\DateRange;
use Src\Domain\Maps\Repositories\MapAnalyticsRepositoryInterface;

final class EloquentMapAnalyticsRepository implements MapAnalyticsRepositoryInterface
{
    /**
     * Get seller performance metrics for a date range
     *
     * @return Collection<int, array<string, mixed>>
     */
    public function getSellerPerformanceMetrics(DateRange $range, ?int $userId = null, ?int $workspaceId = null, ?bool $isExternal = null, ?int $industryId = null): Collection
    {
        // Build the participated_visits subquery dynamically so it respects
        // workspace and is_external filters, and excludes the user's own visits.
        $startQuoted = DB::getPdo()->quote($range->start->toDateTimeString());
        $endQuoted = DB::getPdo()->quote($range->end->toDateTimeString());

        $industryCondition = $industryId !== null ? ' AND mv2.industry_id = ' . (int) $industryId : '';

        $participatedSubquery = '(SELECT COUNT(*) FROM map_visit_participants'
            . ' INNER JOIN map_visits AS mv2 ON map_visit_participants.map_visit_id = mv2.id'
            . ' WHERE map_visit_participants.user_id = users.id'
            . ' AND mv2.user_id != users.id' // Exclude own visits
            . ' AND mv2.visited_at BETWEEN ' . $startQuoted . ' AND ' . $endQuoted
            . $industryCondition;

        if ($workspaceId !== null) {
            $participatedSubquery .= ' AND ('
                . 'EXISTS (SELECT 1 FROM customers AS sub_cx WHERE sub_cx.id = mv2.visitable_id'
                . ' AND mv2.visitable_type = ' . DB::getPdo()->quote('Src\\Domain\\Customers\\Entities\\Customer')
                . ' AND sub_cx.workspace_id = ' . (int) $workspaceId . ')'
                . ' OR EXISTS (SELECT 1 FROM leads AS sub_ld WHERE sub_ld.id = mv2.visitable_id'
                . ' AND mv2.visitable_type = ' . DB::getPdo()->quote('Src\\Domain\\Leads\\Entities\\Lead')
                . ' AND sub_ld.workspace_id = ' . (int) $workspaceId . ')'
                . ')';
        }

        if ($isExternal !== null) {
            $participatedSubquery .= ' AND mv2.is_external = ' . ($isExternal ? '1' : '0');
        }

        $participatedSubquery .= ') as participated_visits';

        $query = DB::table('map_visits')
            ->join('users', 'map_visits.user_id', '=', 'users.id')
            ->whereBetween('map_visits.visited_at', [$range->start, $range->end])
            ->select([
                'users.id as user_id',
                'users.name as user_name',
                DB::raw('COUNT(map_visits.id) as total_visits'),
                DB::raw('COUNT(DISTINCT CONCAT(map_visits.visitable_type, "-", map_visits.visitable_id)) as unique_locations'),
                DB::raw('SUM(CASE WHEN map_visits.box_given = 1 THEN 1 ELSE 0 END) as boxes_distributed'),
                DB::raw('(SUM(CASE WHEN map_visits.protocol IS NOT NULL AND map_visits.protocol != "" THEN 1 ELSE 0 END) / COUNT(map_visits.id) * 100) as note_completion_rate'),
                DB::raw('SUM(CASE WHEN map_visits.visitable_type = "Src\\\\Domain\\\\Customers\\\\Entities\\\\Customer" THEN 1 ELSE 0 END) as customer_visits'),
                DB::raw('SUM(CASE WHEN map_visits.visitable_type = "Src\\\\Domain\\\\Leads\\\\Entities\\\\Lead" THEN 1 ELSE 0 END) as lead_visits'),
                DB::raw('SUM(CASE WHEN map_visits.visit_type = "on_site_visit" THEN 1 ELSE 0 END) as on_site_visits'),
                DB::raw('SUM(CASE WHEN map_visits.visit_type IN ("telephone", "phone_call") THEN 1 ELSE 0 END) as telephone_calls'),
                DB::raw('SUM(CASE WHEN map_visits.visit_type = "email" THEN 1 ELSE 0 END) as email_interactions'),
                DB::raw('SUM(CASE WHEN map_visits.visit_type = "online_meeting" THEN 1 ELSE 0 END) as online_meetings'),
                DB::raw('SUM(CASE WHEN map_visits.visit_type NOT IN ("on_site_visit", "telephone", "phone_call", "email", "online_meeting") OR map_visits.visit_type IS NULL THEN 1 ELSE 0 END) as other_interactions'),
                DB::raw('MAX(map_visits.visited_at) as last_visit_date'),
                DB::raw('0 as territory_coverage'), // Will be calculated separately if needed
                DB::raw($participatedSubquery),
            ])
            ->groupBy('users.id', 'users.name');

        if ($userId) {
            $query->where('map_visits.user_id', $userId);
        }

        if ($workspaceId) {
            $this->scopeByVisitableWorkspace($query, $workspaceId);
        }

        if ($isExternal !== null) {
            $query->where('map_visits.is_external', $isExternal);
        }

        if ($industryId) {
            $query->where('map_visits.industry_id', $industryId);
        }

        $results = $query->get();

        // Include participant-only users (e.g. team leaders who accompany sellers
        // but don't create their own visit records).
        $existingUserIds = $results->pluck('user_id')->toArray();

        $participantOnlyQuery = DB::table('map_visit_participants')
            ->join('map_visits AS mv2', 'map_visit_participants.map_visit_id', '=', 'mv2.id')
            ->join('users', 'map_visit_participants.user_id', '=', 'users.id')
            ->where('mv2.user_id', '!=', DB::raw('map_visit_participants.user_id'))
            ->whereBetween('mv2.visited_at', [$range->start, $range->end]);

        if (!empty($existingUserIds)) {
            $participantOnlyQuery->whereNotIn('map_visit_participants.user_id', $existingUserIds);
        }

        if ($industryId) {
            $participantOnlyQuery->where('mv2.industry_id', $industryId);
        }

        if ($workspaceId !== null) {
            $participantOnlyQuery->where(function ($q) use ($workspaceId) {
                $q->whereExists(function ($sub) use ($workspaceId) {
                    $sub->select(DB::raw(1))
                        ->from('customers AS sub_cx')
                        ->whereRaw('sub_cx.id = mv2.visitable_id')
                        ->where('mv2.visitable_type', 'Src\\Domain\\Customers\\Entities\\Customer')
                        ->where('sub_cx.workspace_id', $workspaceId);
                })->orWhereExists(function ($sub) use ($workspaceId) {
                    $sub->select(DB::raw(1))
                        ->from('leads AS sub_ld')
                        ->whereRaw('sub_ld.id = mv2.visitable_id')
                        ->where('mv2.visitable_type', 'Src\\Domain\\Leads\\Entities\\Lead')
                        ->where('sub_ld.workspace_id', $workspaceId);
                });
            });
        }

        if ($isExternal !== null) {
            $participantOnlyQuery->where('mv2.is_external', $isExternal);
        }

        $participantOnlyUsers = $participantOnlyQuery
            ->select([
                'users.id as user_id',
                'users.name as user_name',
                DB::raw('COUNT(DISTINCT mv2.id) as participated_visits'),
            ])
            ->groupBy('users.id', 'users.name')
            ->get();

        // Merge participant-only users with zeroed-out metrics
        foreach ($participantOnlyUsers as $participant) {
            $results->push((object) [
                'user_id' => $participant->user_id,
                'user_name' => $participant->user_name,
                'total_visits' => 0,
                'unique_locations' => 0,
                'boxes_distributed' => 0,
                'note_completion_rate' => 0,
                'customer_visits' => 0,
                'lead_visits' => 0,
                'on_site_visits' => 0,
                'telephone_calls' => 0,
                'email_interactions' => 0,
                'online_meetings' => 0,
                'other_interactions' => 0,
                'last_visit_date' => null,
                'territory_coverage' => 0,
                'participated_visits' => $participant->participated_visits,
            ]);
        }

        return $results;
    }

    /**
     * Get visit trends over time
     *
     * @return array<int, array{date: string, visits: int}>
     */
    public function getVisitTrends(DateRange $range, ?int $userId = null, ?int $workspaceId = null, ?int $industryId = null): array
    {
        $query = DB::table('map_visits')
            ->join('users', 'map_visits.user_id', '=', 'users.id')
            ->whereBetween('map_visits.visited_at', [$range->start, $range->end])
            ->select([
                DB::raw('DATE(map_visits.visited_at) as date'),
                DB::raw('COUNT(*) as visits'),
            ])
            ->groupBy(DB::raw('DATE(map_visits.visited_at)'))
            ->orderBy('date');

        if ($userId) {
            $query->where('map_visits.user_id', $userId);
        }

        if ($workspaceId) {
            $this->scopeByVisitableWorkspace($query, $workspaceId);
        }

        if ($industryId) {
            $query->where('map_visits.industry_id', $industryId);
        }

        return $query->get()->map(fn ($row) => [
            'date' => $row->date,
            'visits' => (int) $row->visits,
        ])->toArray();
    }

    /**
     * Get unvisited locations (customers/leads with no recent visits)
     *
     * @return Collection<int, array<string, mixed>>
     */
    public function getUnvisitedLocations(int $workspaceId, int $daysSinceLastVisit = 90): Collection
    {
        $cutoffDate = now()->subDays($daysSinceLastVisit);

        // Get customers with no recent visits
        $customers = DB::table('customers')
            ->leftJoin('map_visits', function ($join) use ($cutoffDate) {
                $join->on('customers.id', '=', 'map_visits.visitable_id')
                    ->where('map_visits.visitable_type', 'Src\\Domain\\Customers\\Entities\\Customer')
                    ->where('map_visits.visited_at', '>=', $cutoffDate);
            })
            ->where('customers.workspace_id', $workspaceId)
            ->whereNull('map_visits.id')
            ->select([
                'customers.id',
                'customers.name',
                'customers.latitude',
                'customers.longitude',
                DB::raw('"customer" as type'),
            ])
            ->get();

        // Get leads with no recent visits
        $leads = DB::table('leads')
            ->leftJoin('map_visits', function ($join) use ($cutoffDate) {
                $join->on('leads.id', '=', 'map_visits.visitable_id')
                    ->where('map_visits.visitable_type', 'Src\\Domain\\Leads\\Entities\\Lead')
                    ->where('map_visits.visited_at', '>=', $cutoffDate);
            })
            ->where('leads.workspace_id', $workspaceId)
            ->whereNull('map_visits.id')
            ->select([
                'leads.id',
                'leads.name',
                'leads.latitude',
                'leads.longitude',
                DB::raw('"lead" as type'),
            ])
            ->get();

        return $customers->concat($leads);
    }

    /**
     * Get visit type distribution
     *
     * @return array<int, array{type: string, count: int, percentage: float}>
     */
    public function getVisitTypeDistribution(DateRange $range, ?int $userId = null, ?int $workspaceId = null, ?int $industryId = null): array
    {
        $query = DB::table('map_visits')
            ->join('users', 'map_visits.user_id', '=', 'users.id')
            ->whereBetween('map_visits.visited_at', [$range->start, $range->end])
            ->select([
                'map_visits.visit_type as type',
                DB::raw('COUNT(*) as count'),
            ])
            ->groupBy('map_visits.visit_type');

        if ($userId) {
            $query->where('map_visits.user_id', $userId);
        }

        if ($workspaceId) {
            $this->scopeByVisitableWorkspace($query, $workspaceId);
        }

        if ($industryId) {
            $query->where('map_visits.industry_id', $industryId);
        }

        $results = $query->get();
        $total = $results->sum('count');

        return $results->map(fn ($row) => [
            'type' => $row->type ?? 'unknown',
            'count' => (int) $row->count,
            'percentage' => $total > 0 ? round(($row->count / $total) * 100, 2) : 0,
        ])->toArray();
    }

    /**
     * Get industry distribution
     *
     * @return array<int, array{industry: string, count: int, percentage: float}>
     */
    public function getIndustryDistribution(DateRange $range, ?int $userId = null, ?int $workspaceId = null, ?int $industryId = null): array
    {
        $query = DB::table('map_visits')
            ->join('users', 'map_visits.user_id', '=', 'users.id')
            ->leftJoin('industries', 'map_visits.industry_id', '=', 'industries.id')
            ->whereBetween('map_visits.visited_at', [$range->start, $range->end])
            ->whereNotNull('map_visits.industry_id')
            ->select([
                'industries.name as industry',
                DB::raw('COUNT(*) as count'),
            ])
            ->groupBy('industries.id', 'industries.name');

        if ($userId) {
            $query->where('map_visits.user_id', $userId);
        }

        if ($workspaceId) {
            $this->scopeByVisitableWorkspace($query, $workspaceId);
        }

        if ($industryId) {
            $query->where('map_visits.industry_id', $industryId);
        }

        $results = $query->get();
        $total = $results->sum('count');

        return $results->map(fn ($row) => [
            'industry' => $row->industry ?? 'Unknown',
            'count' => (int) $row->count,
            'percentage' => $total > 0 ? round(($row->count / $total) * 100, 2) : 0,
        ])->toArray();
    }

    /**
     * Get conversion metrics (leads to customers)
     *
     * @return array{totalLeads: int, convertedLeads: int, conversionRate: float}
     */
    public function getConversionMetrics(DateRange $range, ?int $userId = null, ?int $workspaceId = null, ?int $industryId = null): array
    {
        // 1. Get all visits in the range with a single query
        $visitsQuery = DB::table('map_visits')
            ->whereBetween('map_visits.visited_at', [$range->start, $range->end])
            ->select([
                'map_visits.id',
                'map_visits.visitable_id',
                'map_visits.visitable_type',
                'map_visits.visited_at',
            ]);

        if ($userId) {
            $visitsQuery->where('map_visits.user_id', $userId);
        }

        if ($workspaceId) {
            $this->scopeByVisitableWorkspace($visitsQuery, $workspaceId);
        }

        if ($industryId) {
            $visitsQuery->where('map_visits.industry_id', $industryId);
        }

        $visits = $visitsQuery->get();
        $totalVisits = $visits->count();

        if ($totalVisits === 0) {
            return [
                'totalLeads' => 0,
                'convertedLeads' => 0,
                'conversionRate' => 0,
            ];
        }

        // 2. Separate lead and customer visits
        $leadVisits = $visits->filter(fn ($v) => $v->visitable_type === 'Src\\Domain\\Leads\\Entities\\Lead');
        $customerVisits = $visits->filter(fn ($v) => $v->visitable_type === 'Src\\Domain\\Customers\\Entities\\Customer');

        $successCount = 0;

        // 3. Batch query for converted leads (single query instead of N queries)
        if ($leadVisits->isNotEmpty()) {
            $leadIds = $leadVisits->pluck('visitable_id')->unique()->toArray();

            $convertedLeadsQuery = DB::table('leads')
                ->whereIn('id', $leadIds)
                ->where(function ($q) {
                    $q->where('is_converted', 1)
                        ->orWhere('status', 'converted');
                });

            if ($workspaceId) {
                $convertedLeadsQuery->where('workspace_id', $workspaceId);
            }

            $convertedLeadIds = $convertedLeadsQuery->pluck('id')->toArray();

            // Count visits to converted leads
            $successCount += $leadVisits->filter(fn ($v) => in_array($v->visitable_id, $convertedLeadIds))->count();
        }

        // 4. Batch query for customer visits with follow-up offers (optimized)
        if ($customerVisits->isNotEmpty()) {
            $customerIds = $customerVisits->pluck('visitable_id')->unique()->toArray();

            // Get all offers for these customers within the extended range
            $offersQuery = DB::table('offers')
                ->whereIn('customer_id', $customerIds)
                ->where('created_at', '>=', $range->start)
                ->select(['customer_id', 'created_at']);

            if ($workspaceId) {
                $offersQuery->where('workspace_id', $workspaceId);
            }

            $offers = $offersQuery->get()->groupBy('customer_id');

            // Check each customer visit for follow-up offer within 30 days
            foreach ($customerVisits as $visit) {
                $customerOffers = $offers->get($visit->visitable_id);
                if (! $customerOffers) {
                    continue;
                }

                $visitDate = strtotime($visit->visited_at);
                $cutoffDate = strtotime($visit->visited_at.' + 30 days');

                foreach ($customerOffers as $offer) {
                    $offerDate = strtotime($offer->created_at);
                    if ($offerDate >= $visitDate && $offerDate <= $cutoffDate) {
                        $successCount++;
                        break; // Only count once per visit
                    }
                }
            }
        }

        return [
            'totalLeads' => $totalVisits,
            'convertedLeads' => $successCount,
            'conversionRate' => round(($successCount / $totalVisits) * 100, 2),
        ];
    }

    /**
     * Get Sample ROI metrics (box distribution vs conversion)
     */
    public function getBoxRoiMetrics(DateRange $range, ?int $userId = null, ?int $workspaceId = null, ?int $industryId = null): array
    {
        $visitsQuery = DB::table('map_visits')
            ->whereBetween('map_visits.visited_at', [$range->start, $range->end])
            ->select([
                'map_visits.id',
                'map_visits.visitable_id',
                'map_visits.visitable_type',
                'map_visits.visited_at',
                'map_visits.box_given',
                'map_visits.box_types',
            ]);

        if ($userId) {
            $visitsQuery->where('map_visits.user_id', $userId);
        }
        if ($workspaceId) {
            $this->scopeByVisitableWorkspace($visitsQuery, $workspaceId);
        }

        $visits = $visitsQuery->get();

        if ($visits->isEmpty()) {
            return [
                'boxTypeDistribution' => [],
                'conversionWithBox' => 0,
                'conversionWithoutBox' => 0,
            ];
        }

        // Separate visits by type
        $leadVisits = $visits->filter(fn ($v) => $v->visitable_type === 'Src\\Domain\\Leads\\Entities\\Lead');
        $customerVisits = $visits->filter(fn ($v) => $v->visitable_type === 'Src\\Domain\\Customers\\Entities\\Customer');

        // Pre-load converted leads (batch query)
        $convertedLeadIds = [];
        if ($leadVisits->isNotEmpty()) {
            $leadIds = $leadVisits->pluck('visitable_id')->unique()->toArray();
            $convertedLeadsQuery = DB::table('leads')
                ->whereIn('id', $leadIds)
                ->where(fn ($q) => $q->where('is_converted', 1)->orWhere('status', 'converted'));

            if ($workspaceId) {
                $convertedLeadsQuery->where('workspace_id', $workspaceId);
            }

            $convertedLeadIds = $convertedLeadsQuery->pluck('id')->toArray();
        }

        // Pre-load offers for customers (batch query)
        $customerOffers = collect();
        if ($customerVisits->isNotEmpty()) {
            $customerIds = $customerVisits->pluck('visitable_id')->unique()->toArray();
            $offersQuery = DB::table('offers')
                ->whereIn('customer_id', $customerIds)
                ->where('created_at', '>=', $range->start)
                ->select(['customer_id', 'created_at']);

            if ($workspaceId) {
                $offersQuery->where('workspace_id', $workspaceId);
            }

            $customerOffers = $offersQuery->get()->groupBy('customer_id');
        }

        $withBox = ['total' => 0, 'success' => 0];
        $withoutBox = ['total' => 0, 'success' => 0];
        $boxTypes = [];

        foreach ($visits as $visit) {
            $isSuccess = false;

            if ($visit->visitable_type === 'Src\\Domain\\Leads\\Entities\\Lead') {
                $isSuccess = in_array($visit->visitable_id, $convertedLeadIds);
            } else {
                // Check for follow-up offer
                $offers = $customerOffers->get($visit->visitable_id);
                if ($offers) {
                    $visitDate = strtotime($visit->visited_at);
                    $cutoffDate = strtotime($visit->visited_at.' + 30 days');
                    foreach ($offers as $offer) {
                        $offerDate = strtotime($offer->created_at);
                        if ($offerDate >= $visitDate && $offerDate <= $cutoffDate) {
                            $isSuccess = true;
                            break;
                        }
                    }
                }
            }

            if ($visit->box_given) {
                $withBox['total']++;
                if ($isSuccess) {
                    $withBox['success']++;
                }

                $types = $visit->box_types ? json_decode((string) $visit->box_types, true) : [];
                $types = is_array($types) ? $types : [];
                foreach ($types as $type) {
                    $boxTypes[$type] = ($boxTypes[$type] ?? 0) + 1;
                }
            } else {
                $withoutBox['total']++;
                if ($isSuccess) {
                    $withoutBox['success']++;
                }
            }
        }

        return [
            'boxTypeDistribution' => collect($boxTypes)->map(fn ($count, $type) => ['type' => $type, 'count' => $count])->values()->all(),
            'conversionWithBox' => $withBox['total'] > 0 ? round(($withBox['success'] / $withBox['total']) * 100, 2) : 0,
            'conversionWithoutBox' => $withoutBox['total'] > 0 ? round(($withoutBox['success'] / $withoutBox['total']) * 100, 2) : 0,
        ];
    }

    /**
     * Get industry revenue vs engagement metrics
     */
    public function getIndustryRevenueEngagement(DateRange $range, ?int $userId = null, ?int $workspaceId = null, ?int $industryId = null): array
    {
        // 1. Get visit counts per industry
        $visitsQuery = DB::table('map_visits')
            ->join('users', 'map_visits.user_id', '=', 'users.id')
            ->whereBetween('map_visits.visited_at', [$range->start, $range->end])
            ->select('map_visits.industry_id', DB::raw('COUNT(*) as visit_count'))
            ->whereNotNull('map_visits.industry_id')
            ->groupBy('map_visits.industry_id');

        if ($userId) {
            $visitsQuery->where('map_visits.user_id', $userId);
        }
        if ($workspaceId) {
            $this->scopeByVisitableWorkspace($visitsQuery, $workspaceId);
        }

        if ($industryId) {
            $visitsQuery->where('map_visits.industry_id', $industryId);
        }

        $visitStats = $visitsQuery->get()->keyBy('industry_id');

        // 2. Get revenue per industry (from offers in this workspace)
        $revenueQuery = DB::table('offers')
            ->join('customers', 'offers.customer_id', '=', 'customers.id')
            ->select('customers.industry_id', DB::raw('SUM(offers.total) as total_revenue'))
            ->whereNotNull('customers.industry_id')
            ->groupBy('customers.industry_id');

        if ($workspaceId) {
            $revenueQuery->where('offers.workspace_id', $workspaceId);
        }

        $revenueStats = $revenueQuery->get()->keyBy('industry_id');

        // 3. Combine with industry names
        $industries = DB::table('industries')->whereIn('id', $visitStats->keys()->merge($revenueStats->keys()))->get();

        return $industries->map(fn ($industry) => [
            'industry' => $industry->name,
            'visits' => (int) ($visitStats[$industry->id]->visit_count ?? 0),
            'revenue' => (float) ($revenueStats[$industry->id]->total_revenue ?? 0),
        ])->values()->all();
    }

    /**
     * Get conversion velocity (avg days to convert)
     */
    public function getConversionVelocity(DateRange $range, ?int $userId = null, ?int $workspaceId = null, ?int $industryId = null): array
    {
        $query = DB::table('leads')
            ->where('workspace_id', $workspaceId)
            ->where('is_converted', 1)
            ->whereBetween('updated_at', [$range->start, $range->end]) // Converted in this period
            ->whereNotNull('first_contacted_at')
            ->select(DB::raw('AVG(DATEDIFF(updated_at, first_contacted_at)) as avg_days'));

        if ($userId) {
            $query->where('assigned_to_user_id', $userId);
        }

        if ($industryId) {
            // Velocity filter by industry (leads table has industry_id)
            $query->where('industry_id', $industryId);
        }

        $avgDays = $query->first()?->avg_days;

        return [
            'avgDays' => $avgDays !== null ? round((float) $avgDays, 1) : 0,
        ];
    }

    /**
     * Get coordinates and intensity for heatmap
     */
    public function getVisitCoordinates(DateRange $range, ?int $userId = null, ?int $workspaceId = null, ?int $industryId = null): array
    {
        $query = DB::table('map_visits')
            ->whereBetween('map_visits.visited_at', [$range->start, $range->end])
            ->select([
                'map_visits.visitable_id',
                'map_visits.visitable_type',
                DB::raw('MAX(map_visits.visited_at) as last_visit_date'),
                DB::raw('COUNT(*) as visit_count'),
            ])
            ->groupBy('map_visits.visitable_id', 'map_visits.visitable_type');

        if ($userId) {
            $query->where('map_visits.user_id', $userId);
        }
        if ($workspaceId) {
            $this->scopeByVisitableWorkspace($query, $workspaceId);
        }

        $visitables = $query->get();

        if ($visitables->isEmpty()) {
            return [];
        }

        $coords = [];

        // Split by type to perform batch queries
        $customerVisits = $visitables->filter(fn ($v) => $v->visitable_type === 'Src\\Domain\\Customers\\Entities\\Customer');
        $leadVisits = $visitables->filter(fn ($v) => $v->visitable_type === 'Src\\Domain\\Leads\\Entities\\Lead');

        // Batch 1: Customers
        if ($customerVisits->isNotEmpty()) {
            $customerIds = $customerVisits->pluck('visitable_id')->unique()->toArray();

            $customers = DB::table('customers')
                ->select([
                    'customers.id',
                    'customers.name',
                    'customer_map_data.latitude',
                    'customer_map_data.longitude',
                    DB::raw('COALESCE(assigned_users.name, territory_users.name) as responsible_name'),
                ])
                ->join('customer_map_data', 'customers.id', '=', 'customer_map_data.customer_id')
                ->leftJoin('customer_assignments', 'customers.id', '=', 'customer_assignments.customer_id')
                ->leftJoin('users as assigned_users', 'customer_assignments.assigned_user_id', '=', 'assigned_users.id')
                // Territory join logic
                ->leftJoin('customer_addresses as ca_default', function ($join) {
                    $join->on('customers.id', '=', 'ca_default.customer_id')
                        ->where('ca_default.is_default', true);
                })
                ->leftJoin('user_territories as cut', 'ca_default.region_id', '=', 'cut.region_id')
                ->leftJoin('users as territory_users', 'cut.user_id', '=', 'territory_users.id')
                ->whereIn('customers.id', $customerIds)
                ->get()
                ->keyBy('id');

            foreach ($customerVisits as $visit) {
                $entity = $customers->get($visit->visitable_id);
                if ($entity && $entity->latitude && $entity->longitude) {
                    $coords[] = [
                        'visitable_id' => $visit->visitable_id,
                        'visitable_type' => 'customer',
                        'lat' => (float) $entity->latitude,
                        'lng' => (float) $entity->longitude,
                        'intensity' => (float) $visit->visit_count,
                        'visit_count' => (int) $visit->visit_count,
                        'assigned_user_name' => $entity->responsible_name ?? null,
                    ];
                }
            }
        }

        // Batch 2: Leads
        if ($leadVisits->isNotEmpty()) {
            $leadIds = $leadVisits->pluck('visitable_id')->unique()->toArray();

            $leads = DB::table('leads')
                ->select([
                    'leads.id',
                    'leads.company_name',
                    'leads.contact_name',
                    'lead_map_data.latitude',
                    'lead_map_data.longitude',
                    'users.name as responsible_name',
                ])
                ->join('lead_map_data', 'leads.id', '=', 'lead_map_data.lead_id')
                ->leftJoin('users', 'leads.assigned_to_user_id', '=', 'users.id')
                ->whereIn('leads.id', $leadIds)
                ->get()
                ->keyBy('id');

            foreach ($leadVisits as $visit) {
                $entity = $leads->get($visit->visitable_id);
                if ($entity && $entity->latitude && $entity->longitude) {
                    // Determine best name display
                    $name = $entity->company_name ?: $entity->contact_name;
                    if (trim((string) $name) === '') {
                        $name = 'Lead #'.$entity->id;
                    }

                    $coords[] = [
                        'visitable_id' => $visit->visitable_id,
                        'visitable_type' => 'lead',
                        'lat' => (float) $entity->latitude,
                        'lng' => (float) $entity->longitude,
                        'intensity' => (float) $visit->visit_count,
                        'visit_count' => (int) $visit->visit_count,
                        'assigned_user_name' => $entity->responsible_name ?? null,
                    ];
                }
            }
        }

        return $coords;
    }

    /**
     * Get high-value accounts that haven't been visited recently
     */
    public function getNeglectedHighValueAccounts(int $workspaceId, float $minRevenue = 1000, int $daysSinceVisit = 90): Collection
    {
        $cutoffDate = now()->subDays($daysSinceVisit);

        return DB::table('customers')
            ->join('offers', 'customers.id', '=', 'offers.customer_id')
            ->leftJoin('map_visits', function ($join) {
                $join->on('customers.id', '=', 'map_visits.visitable_id')
                    ->where('map_visits.visitable_type', 'Src\\Domain\\Customers\\Entities\\Customer');
            })
            ->where('customers.workspace_id', $workspaceId)
            ->select([
                'customers.id',
                'customers.name',
                DB::raw('SUM(offers.total) as total_revenue'),
                DB::raw('MAX(map_visits.visited_at) as last_visit_date'),
                DB::raw('DATEDIFF(NOW(), MAX(map_visits.visited_at)) as days_since_last_visit'),
            ])
            ->groupBy('customers.id', 'customers.name')
            ->having('total_revenue', '>=', $minRevenue)
            ->havingRaw('MAX(map_visits.visited_at) < ? OR MAX(map_visits.visited_at) IS NULL', [$cutoffDate])
            ->orderByDesc('total_revenue')
            ->get();
    }

    private function scopeByVisitableWorkspace($query, int $workspaceId): void
    {
        $query->leftJoin('customers as scope_cx', function ($join) {
            $join->on('map_visits.visitable_id', '=', 'scope_cx.id')
                ->where('map_visits.visitable_type', 'Src\\Domain\\Customers\\Entities\\Customer');
        })
            ->leftJoin('leads as scope_ld', function ($join) {
                $join->on('map_visits.visitable_id', '=', 'scope_ld.id')
                    ->where('map_visits.visitable_type', 'Src\\Domain\\Leads\\Entities\\Lead');
            })
            ->where(function ($q) use ($workspaceId) {
                $q->where('scope_cx.workspace_id', $workspaceId)
                    ->orWhere('scope_ld.workspace_id', $workspaceId);
            });
    }

    public function getSellerActivity(int $workspaceId, int $userId, int $page = 1, int $perPage = 20, ?DateRange $dateRange = null): array
    {
        $now = now();
        $weekAgo = $now->copy()->subWeek();
        $monthAgo = $now->copy()->subMonth();

        // 1. Statistics
        $statsQuery = DB::table('map_visits')->where('map_visits.user_id', $userId);
        if ($dateRange) {
            $statsQuery->whereBetween('map_visits.visited_at', [$dateRange->start, $dateRange->end]);
        }
        $this->scopeByVisitableWorkspace($statsQuery, $workspaceId);

        $stats = $statsQuery->selectRaw('
                COUNT(*) as total_visits,
                COUNT(CASE WHEN map_visits.visited_at >= ? THEN 1 END) as weekly_visits,
                COUNT(CASE WHEN map_visits.visited_at >= ? THEN 1 END) as monthly_visits,
                COUNT(DISTINCT CASE WHEN map_visits.visitable_type = "Src\\\\Domain\\\\Customers\\\\Entities\\\\Customer" THEN map_visits.visitable_id END) as unique_customers,
                COUNT(DISTINCT CASE WHEN map_visits.visitable_type = "Src\\\\Domain\\\\Leads\\\\Entities\\\\Lead" THEN map_visits.visitable_id END) as unique_leads
            ', [$weekAgo, $monthAgo])
            ->first();

        // 2. Recent Visits (Paginated)
        $recentVisitsQuery = DB::table('map_visits')->where('map_visits.user_id', $userId);
        if ($dateRange) {
            $recentVisitsQuery->whereBetween('map_visits.visited_at', [$dateRange->start, $dateRange->end]);
        }
        $this->scopeByVisitableWorkspace($recentVisitsQuery, $workspaceId);

        $recentVisitsPaginator = $recentVisitsQuery
            ->leftJoin('customer_addresses', function ($join) {
                // Join on the aliased table from scopeByVisitableWorkspace ('scope_cx')
                $join->on('scope_cx.id', '=', 'customer_addresses.customer_id')
                    ->where('customer_addresses.is_default', 1);
            })
            ->leftJoin('lead_companies', 'scope_ld.company_id', '=', 'lead_companies.id')
            ->leftJoin('industries', 'map_visits.industry_id', '=', 'industries.id')
            ->select([
                'map_visits.id',
                'map_visits.visited_at',
                'map_visits.created_at', // Select created_at for display if needed, but we order by it
                'map_visits.visit_type',
                'map_visits.protocol',
                'map_visits.box_given',
                'map_visits.visitable_type',
                'map_visits.visitable_id',
                DB::raw('COALESCE(scope_cx.name, scope_ld.company_name, lead_companies.name, scope_ld.contact_name, CASE WHEN scope_ld.id IS NOT NULL THEN CONCAT("Lead #", scope_ld.id) WHEN scope_cx.id IS NOT NULL THEN CONCAT("Kunde #", scope_cx.id) ELSE NULL END) as visitable_name'),
                DB::raw('COALESCE(customer_addresses.city, JSON_UNQUOTE(JSON_EXTRACT(scope_ld.plz_data, "$.city"))) as visitable_city'),
                'industries.name as industry_name',
            ])
            ->orderByDesc('map_visits.visited_at')
            ->paginate($perPage, ['*'], 'page', $page);

        // 3. Visit Types Breakdown
        $breakdownQuery = DB::table('map_visits')->where('map_visits.user_id', $userId);
        if ($dateRange) {
            $breakdownQuery->whereBetween('map_visits.visited_at', [$dateRange->start, $dateRange->end]);
        }
        $this->scopeByVisitableWorkspace($breakdownQuery, $workspaceId);

        $visitTypesBreakdown = $breakdownQuery
            ->select('map_visits.visit_type', DB::raw('COUNT(*) as count'))
            ->groupBy('map_visits.visit_type')
            ->get()
            ->map(fn ($row) => [
                'type' => $row->visit_type,
                'count' => (int) $row->count,
            ])
            ->toArray();

        // 4. Top Customers
        $topCustomersQuery = DB::table('map_visits')
            ->join('customers', function ($join) use ($workspaceId) {
                $join->on('map_visits.visitable_id', '=', 'customers.id')
                    ->where('map_visits.visitable_type', 'Src\\Domain\\Customers\\Entities\\Customer')
                    ->where('customers.workspace_id', $workspaceId);
            })
            ->leftJoin('customer_addresses', function ($join) {
                $join->on('customers.id', '=', 'customer_addresses.customer_id')
                    ->where('customer_addresses.is_default', 1);
            })
            ->where('map_visits.user_id', $userId);

        if ($dateRange) {
            $topCustomersQuery->whereBetween('map_visits.visited_at', [$dateRange->start, $dateRange->end]);
        }

        $topCustomers = $topCustomersQuery
            ->select([
                'customers.id',
                DB::raw('COALESCE(customers.name, customers.company) as name'),
                'customer_addresses.city',
                DB::raw('COUNT(map_visits.id) as visit_count'),
                DB::raw('MAX(map_visits.visited_at) as last_visit'),
            ])
            ->groupBy('customers.id', 'customers.name', 'customers.company', 'customer_addresses.city')
            ->orderByDesc('visit_count')
            ->limit(5)
            ->get();

        // 5. Top Leads
        $topLeadsQuery = DB::table('map_visits')
            ->join('leads', function ($join) use ($workspaceId) {
                $join->on('map_visits.visitable_id', '=', 'leads.id')
                    ->where('map_visits.visitable_type', 'Src\\Domain\\Leads\\Entities\\Lead')
                    ->where('leads.workspace_id', $workspaceId);
            })
            ->where('map_visits.user_id', $userId);

        if ($dateRange) {
            $topLeadsQuery->whereBetween('map_visits.visited_at', [$dateRange->start, $dateRange->end]);
        }

        $topLeads = $topLeadsQuery
            ->select([
                'leads.id',
                DB::raw('COALESCE(leads.company_name, leads.contact_name) as name'),
                DB::raw('JSON_UNQUOTE(JSON_EXTRACT(leads.plz_data, "$.city")) as city'),
                DB::raw('COUNT(map_visits.id) as visit_count'),
                DB::raw('MAX(map_visits.visited_at) as last_visit'),
            ])
            ->groupBy('leads.id', 'leads.company_name', 'leads.contact_name', 'leads.plz_data')
            ->orderByDesc('visit_count')
            ->limit(5)
            ->get();

        return [
            'stats' => [
                'total_visits' => (int) $stats->total_visits,
                'weekly_visits' => (int) $stats->weekly_visits,
                'monthly_visits' => (int) $stats->monthly_visits,
                'unique_customers' => (int) $stats->unique_customers,
                'unique_leads' => (int) $stats->unique_leads,
            ],
            'recent_visits' => $recentVisitsPaginator->items(),
            'pagination' => [
                'current_page' => $recentVisitsPaginator->currentPage(),
                'last_page' => $recentVisitsPaginator->lastPage(),
                'per_page' => $recentVisitsPaginator->perPage(),
                'total' => $recentVisitsPaginator->total(),
            ],
            'visit_types_breakdown' => $visitTypesBreakdown,
            'top_customers' => $topCustomers,
            'top_leads' => $topLeads,
        ];
    }

    public function getGlobalActivity(int $workspaceId, bool $isExternal, int $page = 1, int $perPage = 20, ?DateRange $dateRange = null): array
    {
        $now = now();
        $weekAgo = $now->copy()->subWeek();
        $monthAgo = $now->copy()->subMonth();

        // Base Query Callback to apply filters
        $applyFilters = function ($query) use ($workspaceId, $isExternal, $dateRange) {
            $query->where('map_visits.is_external', $isExternal);
            if ($dateRange) {
                $query->whereBetween('map_visits.visited_at', [$dateRange->start, $dateRange->end]);
            }
            $this->scopeByVisitableWorkspace($query, $workspaceId);
        };

        // 1. Statistics
        $statsQuery = DB::table('map_visits');
        $applyFilters($statsQuery);

        $stats = $statsQuery->selectRaw('
                COUNT(*) as total_visits,
                COUNT(CASE WHEN map_visits.visited_at >= ? THEN 1 END) as weekly_visits,
                COUNT(CASE WHEN map_visits.visited_at >= ? THEN 1 END) as monthly_visits,
                COUNT(DISTINCT CASE WHEN map_visits.visitable_type = "Src\\\\Domain\\\\Customers\\\\Entities\\\\Customer" THEN map_visits.visitable_id END) as unique_customers,
                COUNT(DISTINCT CASE WHEN map_visits.visitable_type = "Src\\\\Domain\\\\Leads\\\\Entities\\\\Lead" THEN map_visits.visitable_id END) as unique_leads
            ', [$weekAgo, $monthAgo])
            ->first();

        // 2. Recent Visits (Paginated)
        $recentVisitsQuery = DB::table('map_visits');
        $applyFilters($recentVisitsQuery);

        $recentVisitsPaginator = $recentVisitsQuery
            ->leftJoin('customer_addresses', function ($join) {
                // Join on the aliased table from scopeByVisitableWorkspace ('scope_cx')
                $join->on('scope_cx.id', '=', 'customer_addresses.customer_id')
                    ->where('customer_addresses.is_default', 1);
            })
            ->leftJoin('lead_companies', 'scope_ld.company_id', '=', 'lead_companies.id')
            ->leftJoin('industries', 'map_visits.industry_id', '=', 'industries.id')
            ->leftJoin('users', 'map_visits.user_id', '=', 'users.id')
            ->select([
                'map_visits.id',
                'map_visits.visited_at',
                'map_visits.created_at',
                'map_visits.visit_type',
                'map_visits.protocol',
                'map_visits.box_given',
                'map_visits.visitable_type',
                'map_visits.visitable_id',
                'users.name as user_name',
                DB::raw('COALESCE(scope_cx.name, scope_ld.company_name, lead_companies.name, scope_ld.contact_name, CASE WHEN scope_ld.id IS NOT NULL THEN CONCAT("Lead #", scope_ld.id) WHEN scope_cx.id IS NOT NULL THEN CONCAT("Kunde #", scope_cx.id) ELSE NULL END) as visitable_name'),
                DB::raw('COALESCE(customer_addresses.city, JSON_UNQUOTE(JSON_EXTRACT(scope_ld.plz_data, "$.city"))) as visitable_city'),
                'industries.name as industry_name',
            ])
            ->orderByDesc('map_visits.visited_at')
            ->paginate($perPage, ['*'], 'page', $page);

        // 3. Visit Types Breakdown
        $breakdownQuery = DB::table('map_visits');
        $applyFilters($breakdownQuery);

        $visitTypesBreakdown = $breakdownQuery
            ->select('map_visits.visit_type', DB::raw('COUNT(*) as count'))
            ->groupBy('map_visits.visit_type')
            ->get()
            ->map(fn ($row) => [
                'type' => $row->visit_type,
                'count' => (int) $row->count,
            ])
            ->toArray();

        // 4. Top Customers
        $topCustomersQuery = DB::table('map_visits')
            ->join('customers', function ($join) use ($workspaceId) {
                $join->on('map_visits.visitable_id', '=', 'customers.id')
                    ->where('map_visits.visitable_type', 'Src\\Domain\\Customers\\Entities\\Customer')
                    ->where('customers.workspace_id', $workspaceId);
            })
            ->leftJoin('customer_addresses', function ($join) {
                $join->on('customers.id', '=', 'customer_addresses.customer_id')
                    ->where('customer_addresses.is_default', 1);
            });

        // Apply manual filters since we joined tables differently
        $topCustomersQuery->where('map_visits.is_external', $isExternal);
        if ($dateRange) {
            $topCustomersQuery->whereBetween('map_visits.visited_at', [$dateRange->start, $dateRange->end]);
        }

        $topCustomers = $topCustomersQuery
            ->select([
                'customers.id',
                DB::raw('COALESCE(customers.name, customers.company) as name'),
                'customer_addresses.city',
                DB::raw('COUNT(map_visits.id) as visit_count'),
                DB::raw('MAX(map_visits.visited_at) as last_visit'),
            ])
            ->groupBy('customers.id', 'customers.name', 'customers.company', 'customer_addresses.city')
            ->orderByDesc('visit_count')
            ->limit(5)
            ->get();

        // 5. Top Leads
        $topLeadsQuery = DB::table('map_visits')
            ->join('leads', function ($join) use ($workspaceId) {
                $join->on('map_visits.visitable_id', '=', 'leads.id')
                    ->where('map_visits.visitable_type', 'Src\\Domain\\Leads\\Entities\\Lead')
                    ->where('leads.workspace_id', $workspaceId);
            });

        // Apply manual filters
        $topLeadsQuery->where('map_visits.is_external', $isExternal);
        if ($dateRange) {
            $topLeadsQuery->whereBetween('map_visits.visited_at', [$dateRange->start, $dateRange->end]);
        }

        $topLeads = $topLeadsQuery
            ->select([
                'leads.id',
                DB::raw('COALESCE(leads.company_name, leads.contact_name) as name'),
                DB::raw('JSON_UNQUOTE(JSON_EXTRACT(leads.plz_data, "$.city")) as city'),
                DB::raw('COUNT(map_visits.id) as visit_count'),
                DB::raw('MAX(map_visits.visited_at) as last_visit'),
            ])
            ->groupBy('leads.id', 'leads.company_name', 'leads.contact_name', 'leads.plz_data')
            ->orderByDesc('visit_count')
            ->limit(5)
            ->get();

        return [
            'stats' => [
                'total_visits' => (int) $stats->total_visits,
                'weekly_visits' => (int) $stats->weekly_visits,
                'monthly_visits' => (int) $stats->monthly_visits,
                'unique_customers' => (int) $stats->unique_customers,
                'unique_leads' => (int) $stats->unique_leads,
            ],
            'recent_visits' => $recentVisitsPaginator->items(),
            'pagination' => [
                'current_page' => $recentVisitsPaginator->currentPage(),
                'last_page' => $recentVisitsPaginator->lastPage(),
                'per_page' => $recentVisitsPaginator->perPage(),
                'total' => $recentVisitsPaginator->total(),
            ],
            'visit_types_breakdown' => $visitTypesBreakdown,
            'top_customers' => $topCustomers,
            'top_leads' => $topLeads,
        ];
    }
}
