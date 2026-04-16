<?php

declare(strict_types=1);

namespace Src\Application\Maps\CommandHandlers;

use Illuminate\Support\Facades\DB;
use Src\Application\Maps\Commands\SavePlannedRouteCommand;
use Src\Domain\Maps\Entities\PlannedRoute;

final readonly class SavePlannedRouteHandler
{
    public function handle(SavePlannedRouteCommand $command): PlannedRoute
    {
        return DB::transaction(function () use ($command) {
            if ($command->routeId) {
                $route = PlannedRoute::where('id', $command->routeId)
                    ->where('user_id', $command->userId)
                    ->firstOrFail();

                $route->update([
                    'name' => $command->name,
                    'starting_address' => $command->startingAddress,
                    'starting_lat' => $command->startingLat,
                    'starting_lng' => $command->startingLng,
                    'total_distance_meters' => $command->totalDistanceMeters,
                    'total_duration_seconds' => $command->totalDurationSeconds,
                    'optimized' => $command->optimized,
                ]);

                $route->stops()->delete();
            } else {
                $route = PlannedRoute::create([
                    'user_id' => $command->userId,
                    'workspace_id' => $command->workspaceId,
                    'name' => $command->name,
                    'starting_address' => $command->startingAddress,
                    'starting_lat' => $command->startingLat,
                    'starting_lng' => $command->startingLng,
                    'total_distance_meters' => $command->totalDistanceMeters,
                    'total_duration_seconds' => $command->totalDurationSeconds,
                    'optimized' => $command->optimized,
                ]);
            }

            foreach ($command->stops as $stop) {
                $route->stops()->create($stop);
            }

            return $route->load('stops');
        });
    }
}
