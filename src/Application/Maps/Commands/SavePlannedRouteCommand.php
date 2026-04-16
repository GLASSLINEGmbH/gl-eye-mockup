<?php

declare(strict_types=1);

namespace Src\Application\Maps\Commands;

final readonly class SavePlannedRouteCommand
{
    /**
     * @param  array<int, array{
     *     stoppable_type: string,
     *     stoppable_id: int,
     *     order: int,
     *     name: ?string,
     *     address: ?string,
     *     lat: ?float,
     *     lng: ?float,
     *     leg_distance_meters: ?int,
     *     leg_duration_seconds: ?int
     * }>  $stops
     */
    public function __construct(
        public int $userId,
        public int $workspaceId,
        public array $stops,
        public ?string $name = null,
        public ?string $startingAddress = null,
        public ?float $startingLat = null,
        public ?float $startingLng = null,
        public ?int $totalDistanceMeters = null,
        public ?int $totalDurationSeconds = null,
        public bool $optimized = false,
        public ?int $routeId = null,
    ) {}
}
