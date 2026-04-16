<?php

declare(strict_types=1);

namespace Src\Application\Maps\QueryHandlers;

use Src\Application\Maps\Data\PointVisitsData;
use Src\Application\Maps\Queries\GetPointVisitsQuery;
use Src\Domain\Maps\Entities\MapVisit;

final readonly class GetPointVisitsHandler
{
    public function handle(GetPointVisitsQuery $query): PointVisitsData
    {
        // Core query builder
        $q = MapVisit::query()
            ->where('visitable_type', $query->visitableType)
            ->where('visitable_id', $query->visitableId);

        // Optimized Stats Calculation using DB Aggregates
        $now = now();
        $weekStart = $now->copy()->startOfWeek();
        $monthStart = $now->copy()->startOfMonth();
        $last12Months = $now->copy()->subMonths(12);

        $total = (clone $q)->count();
        $weekly = (clone $q)->where('visited_at', '>=', $weekStart)->count();
        $monthly = (clone $q)->where('visited_at', '>=', $monthStart)->count();
        $last12MonthsCount = (clone $q)->where('visited_at', '>=', $last12Months)->count();

        $stats = [
            'weekly' => $weekly,
            'monthly' => $monthly,
            'average' => round($last12MonthsCount / 12, 1),
            'total' => $total,
        ];

        // Fetch only the 10 most recent visits
        $recentVisits = (clone $q)
            ->with(['user:id,name', 'industry', 'participants:id,name'])
            ->orderByDesc('visited_at')
            ->limit(10)
            ->get();

        // Transform the visits here so the controller only returns what is needed
        // Assuming we return the Collection or transform it.
        // The original controller returned a transformed JSON.
        // Let's return the Eloquent collection and let the controller or resource transform it?
        // OR transform it here to a DTO/array?
        // The user wants "lean controllers".
        // Let's return the Raw data in the DTO, mapping is often presentation concern.
        // However, DTO should probably hold Data objects, not Eloquent models.
        // For now, to keep it simple and strictly "lean controller", I'll pass the Eloquent collection
        // in the DTO (it's Data transfer, maybe slightly dirty but common in Laravel Clean Arch if not strict).
        // OR better: Return array.

        return new PointVisitsData(
            stats: $stats,
            recentVisits: $recentVisits->toArray() // Eager loaded data included
        );
    }
}
