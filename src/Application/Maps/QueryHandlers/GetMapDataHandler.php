<?php

declare(strict_types=1);

namespace Src\Application\Maps\QueryHandlers;

use Src\Application\Maps\Data\MapPointData;
use Src\Application\Maps\Queries\GetMapDataQuery;
use Src\Domain\Maps\Repositories\MapDataRepositoryInterface;
use Src\Domain\Maps\Services\ColorDeterminationService;

final readonly class GetMapDataHandler
{
    public function __construct(
        private MapDataRepositoryInterface $mapDataRepository,
        private ColorDeterminationService $colorService
    ) {}

    /**
     * @return array{customers: array, leads: array}
     */
    public function handle(GetMapDataQuery $query): array
    {
        // Use raw SQL path for maximum performance (bypasses Eloquent + MapPointData + Carbon)
        return $this->mapDataRepository->getMarkerEssentialsRaw(
            $query->workspaceId,
            $query->limit,
            $query->restrictCustomersToUserId,
            $query->restrictLeadsToUserId
        );
    }

    /**
     * @return array{customers: array<MapPointData>, leads: array<MapPointData>}
     */
    private function handleLite(GetMapDataQuery $query): array
    {
        $essentials = $this->mapDataRepository->getMarkerEssentials(
            $query->workspaceId,
            $query->limit,
            $query->restrictCustomersToUserId,
            $query->restrictLeadsToUserId
        );

        $customerData = [];
        $leadData = [];

        foreach ($essentials as $point) {
            $isCustomer = $point->point_type === 'customer';

            // Determine colors
            $cachedColors = $point->cached_colors;
            if (is_string($cachedColors)) {
                $cachedColors = json_decode($cachedColors, true);
            }

            if (! empty($cachedColors) && is_array($cachedColors)) {
                $colors = $cachedColors;
            } else {
                $colors = $isCustomer
                    ? $this->colorService->determineColors(0, [], false)
                    : $this->colorService->determineLeadColor();
            }

            $shape = $point->map_shape ?? $this->determineShape((bool) $point->map_visited, $point->map_last_visited_at ? (string) $point->map_last_visited_at : null);

            $pointData = new MapPointData(
                id: $point->id,
                type: $point->point_type,
                name: $point->name ?? null,
                company: $point->company ?? null,
                email: $point->email ?? null,
                phone: null,
                website: null,
                street: null,
                city: null,
                postalCode: null,
                state: null,
                countryId: null,
                countryName: null,
                lat: (float) $point->latitude,
                lng: (float) $point->longitude,
                totalOrders: null,
                totalValue: null,
                revenueByYear: [],
                offerVolumeByYear: [],
                colors: $colors,
                isExistingCustomer: false,
                mapVisited: (bool) $point->map_visited,
                mapLastVisitedAt: $point->map_last_visited_at ? \Illuminate\Support\Carbon::parse($point->map_last_visited_at)->toISOString() : null,
                mapShape: $shape,
                mapNotes: null,
                industry: null,
                industryId: null,
                priority_color: $point->priority_color ?? null,
                assignedUser: $point->assigned_user_name ?? null,
                regionId: $point->region_id ? (int) $point->region_id : null,
            );

            if ($isCustomer) {
                $customerData[] = $pointData;
            } else {
                $leadData[] = $pointData;
            }
        }

        return [
            'customers' => $customerData,
            'leads' => $leadData,
        ];
    }

    private function determineShape(bool $visited, ?string $lastVisitedAt): string
    {
        if (! $visited || ! $lastVisitedAt) {
            return 'circle';
        }

        $lastVisited = \Illuminate\Support\Carbon::parse($lastVisitedAt);
        if ($lastVisited->isAfter(now()->subYear())) {
            return 'triangle';
        }

        return 'square';
    }
}
