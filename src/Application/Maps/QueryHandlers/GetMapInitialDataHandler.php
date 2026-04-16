<?php

declare(strict_types=1);

namespace Src\Application\Maps\QueryHandlers;

use Illuminate\Support\Facades\Cache;
use Src\Application\Maps\Queries\GetMapInitialDataQuery;
use Src\Domain\Customers\Entities\Industry;
use Src\Domain\Maps\Repositories\MapDataRepositoryInterface;
use Src\Domain\Users\Entities\User;

final class GetMapInitialDataHandler
{
    public function __construct(
        private readonly MapDataRepositoryInterface $mapDataRepository
    ) {}

    public function handle(GetMapInitialDataQuery $query): array
    {
        $workspaceId = $query->workspaceId->value();

        // Load industries for dropdown
        $industries = Industry::query()
            ->where('active', true)
            ->orderBy('name')
            ->get(['id', 'name'])
            ->map(fn ($i) => ['id' => $i->id, 'name' => $i->name])
            ->toArray();

        // Load users for participants dropdown
        $users = User::query()
            ->whereHas('roles', fn ($q) => $q->whereIn('name', ['Sales Representative', 'Sales Team Leader', 'External Sales Representative']))
            ->orderBy('name')
            ->get(['id', 'name', 'last_name'])
            ->map(fn ($u) => ['id' => $u->id, 'name' => trim($u->name.' '.$u->last_name)])
            ->toArray();

        // Get total counts
        // Cache keys must include restriction ID to prevent data leak between users
        $customerCacheKey = "map_total_customers_{$workspaceId}";
        if ($query->restrictCustomersToUserId) {
            $customerCacheKey .= "_user_{$query->restrictCustomersToUserId}";
        }

        $totalCustomers = Cache::remember(
            $customerCacheKey,
            300,
            fn () => $this->mapDataRepository->getTotalCustomersWithCoordinatesCount(
                $query->workspaceId,
                $query->restrictCustomersToUserId
            )
        );

        $leadCacheKey = "map_total_leads_{$workspaceId}";
        if ($query->restrictLeadsToUserId) {
            $leadCacheKey .= "_user_{$query->restrictLeadsToUserId}";
        }

        $totalLeads = Cache::remember(
            $leadCacheKey,
            300,
            fn () => $this->mapDataRepository->getTotalLeadsWithCoordinatesCount(
                $query->workspaceId,
                $query->restrictLeadsToUserId
            )
        );

        return [
            'industries' => $industries,
            'users' => $users,
            'counts' => [
                'total_customers' => $totalCustomers,
                'total_leads' => $totalLeads,
            ],
        ];
    }
}
