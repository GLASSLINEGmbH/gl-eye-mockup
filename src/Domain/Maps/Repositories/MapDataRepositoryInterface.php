<?php

declare(strict_types=1);

namespace Src\Domain\Maps\Repositories;

use Illuminate\Support\Collection;
use Src\Domain\Maps\ValueObjects\MapBounds;
use Src\Domain\Shared\ValueObjects\WorkspaceId;

interface MapDataRepositoryInterface
{
    /**
     * Get customers with coordinates for map display.
     */
    public function getCustomersWithCoordinates(
        WorkspaceId $workspaceId,
        ?int $limit = null,
        ?int $offset = null,
        ?MapBounds $bounds = null,
        ?string $search = null,
        ?bool $visited = null,
        array $regionIds = [],
        ?int $restrictToUserId = null
    ): Collection;

    /**
     * Get leads with coordinates for map display.
     */
    public function getLeadsWithCoordinates(
        WorkspaceId $workspaceId,
        ?int $limit = null,
        ?int $offset = null,
        ?MapBounds $bounds = null,
        ?string $search = null,
        ?bool $visited = null,
        array $regionIds = [],
        ?int $restrictToUserId = null
    ): Collection;

    /**
     * Get visit history for a customer.
     */
    public function getCustomerVisits(int $customerId): Collection;

    /**
     * Get visit history for a lead.
     */
    public function getLeadVisits(int $leadId): Collection;

    /**
     * Get essential marker data for fast initial loading.
     */
    public function getMarkerEssentials(
        WorkspaceId $workspaceId,
        ?int $limit = null,
        ?int $restrictCustomersToUserId = null,
        ?int $restrictLeadsToUserId = null
    ): Collection;

    /**
     * Get essential marker data using raw SQL for maximum performance.
     * Returns pre-built arrays ready for JSON response (no Eloquent hydration).
     *
     * @return array{customers: array<array>, leads: array<array>}
     */
    public function getMarkerEssentialsRaw(
        WorkspaceId $workspaceId,
        ?int $limit = null,
        ?int $restrictCustomersToUserId = null,
        ?int $restrictLeadsToUserId = null
    ): array;

    /**
     * Get total count of customers with coordinates.
     */
    public function getTotalCustomersWithCoordinatesCount(WorkspaceId $workspaceId, ?int $restrictToUserId = null): int;

    /**
     * Get total count of leads with coordinates.
     */
    public function getTotalLeadsWithCoordinatesCount(WorkspaceId $workspaceId, ?int $restrictToUserId = null): int;
}
