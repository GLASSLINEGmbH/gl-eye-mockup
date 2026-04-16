<?php

declare(strict_types=1);

namespace Src\Presentation\MapsManagement\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Src\Application\Maps\CommandHandlers\DeletePlannedRouteHandler;
use Src\Application\Maps\CommandHandlers\SavePlannedRouteHandler;
use Src\Application\Maps\Commands\DeletePlannedRouteCommand;
use Src\Application\Maps\Commands\SavePlannedRouteCommand;
use Src\Application\Maps\Queries\GetUserPlannedRoutesQuery;
use Src\Application\Maps\QueryHandlers\GetUserPlannedRoutesHandler;
use Src\Domain\Maps\Entities\PlannedRoute;

class PlannedRouteController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $workspaceId = $user->current_workspace_id ?? $user->getAllowedWorkspaceIds()[0] ?? 1;

        $handler = new GetUserPlannedRoutesHandler;
        $routes = $handler->handle(new GetUserPlannedRoutesQuery(
            userId: $user->id,
            workspaceId: $workspaceId,
        ));

        return response()->json([
            'routes' => $routes->map(fn (PlannedRoute $route) => [
                'id' => $route->id,
                'name' => $route->name,
                'stops_count' => $route->stops_count,
                'total_distance_meters' => $route->total_distance_meters,
                'total_duration_seconds' => $route->total_duration_seconds,
                'optimized' => $route->optimized,
                'created_at' => $route->created_at->toISOString(),
                'updated_at' => $route->updated_at->toISOString(),
            ]),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $user = $request->user();
        $workspaceId = $user->current_workspace_id ?? $user->getAllowedWorkspaceIds()[0] ?? 1;

        $validated = $request->validate([
            'name' => 'nullable|string|max:255',
            'starting_address' => 'nullable|string|max:500',
            'starting_lat' => 'nullable|numeric|between:-90,90',
            'starting_lng' => 'nullable|numeric|between:-180,180',
            'total_distance_meters' => 'nullable|integer|min:0',
            'total_duration_seconds' => 'nullable|integer|min:0',
            'optimized' => 'boolean',
            'stops' => 'required|array|min:1|max:25',
            'stops.*.stoppable_type' => 'required|string|in:customer,lead',
            'stops.*.stoppable_id' => 'required|integer',
            'stops.*.order' => 'required|integer|min:0',
            'stops.*.name' => 'nullable|string|max:255',
            'stops.*.address' => 'nullable|string|max:500',
            'stops.*.lat' => 'nullable|numeric|between:-90,90',
            'stops.*.lng' => 'nullable|numeric|between:-180,180',
            'stops.*.leg_distance_meters' => 'nullable|integer|min:0',
            'stops.*.leg_duration_seconds' => 'nullable|integer|min:0',
        ]);

        $handler = new SavePlannedRouteHandler;
        $route = $handler->handle(new SavePlannedRouteCommand(
            userId: $user->id,
            workspaceId: $workspaceId,
            stops: $validated['stops'],
            name: $validated['name'] ?? null,
            startingAddress: $validated['starting_address'] ?? null,
            startingLat: isset($validated['starting_lat']) ? (float) $validated['starting_lat'] : null,
            startingLng: isset($validated['starting_lng']) ? (float) $validated['starting_lng'] : null,
            totalDistanceMeters: $validated['total_distance_meters'] ?? null,
            totalDurationSeconds: $validated['total_duration_seconds'] ?? null,
            optimized: $validated['optimized'] ?? false,
        ));

        return response()->json([
            'route' => $this->formatRoute($route),
        ], 201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => 'nullable|string|max:255',
            'starting_address' => 'nullable|string|max:500',
            'starting_lat' => 'nullable|numeric|between:-90,90',
            'starting_lng' => 'nullable|numeric|between:-180,180',
            'total_distance_meters' => 'nullable|integer|min:0',
            'total_duration_seconds' => 'nullable|integer|min:0',
            'optimized' => 'boolean',
            'stops' => 'required|array|min:1|max:25',
            'stops.*.stoppable_type' => 'required|string|in:customer,lead',
            'stops.*.stoppable_id' => 'required|integer',
            'stops.*.order' => 'required|integer|min:0',
            'stops.*.name' => 'nullable|string|max:255',
            'stops.*.address' => 'nullable|string|max:500',
            'stops.*.lat' => 'nullable|numeric|between:-90,90',
            'stops.*.lng' => 'nullable|numeric|between:-180,180',
            'stops.*.leg_distance_meters' => 'nullable|integer|min:0',
            'stops.*.leg_duration_seconds' => 'nullable|integer|min:0',
        ]);

        $workspaceId = $user->current_workspace_id ?? $user->getAllowedWorkspaceIds()[0] ?? 1;

        $handler = new SavePlannedRouteHandler;
        $route = $handler->handle(new SavePlannedRouteCommand(
            userId: $user->id,
            workspaceId: $workspaceId,
            stops: $validated['stops'],
            name: $validated['name'] ?? null,
            startingAddress: $validated['starting_address'] ?? null,
            startingLat: isset($validated['starting_lat']) ? (float) $validated['starting_lat'] : null,
            startingLng: isset($validated['starting_lng']) ? (float) $validated['starting_lng'] : null,
            totalDistanceMeters: $validated['total_distance_meters'] ?? null,
            totalDurationSeconds: $validated['total_duration_seconds'] ?? null,
            optimized: $validated['optimized'] ?? false,
            routeId: $id,
        ));

        return response()->json([
            'route' => $this->formatRoute($route),
        ]);
    }

    public function show(Request $request, int $id): JsonResponse
    {
        $user = $request->user();
        $route = PlannedRoute::where('id', $id)
            ->where('user_id', $user->id)
            ->with('stops')
            ->firstOrFail();

        return response()->json([
            'route' => $this->formatRoute($route),
        ]);
    }

    public function destroy(Request $request, int $id): JsonResponse
    {
        $user = $request->user();

        $handler = new DeletePlannedRouteHandler;
        $handler->handle(new DeletePlannedRouteCommand(
            routeId: $id,
            userId: $user->id,
        ));

        return response()->json(['success' => true]);
    }

    private function formatRoute(PlannedRoute $route): array
    {
        return [
            'id' => $route->id,
            'name' => $route->name,
            'starting_address' => $route->starting_address,
            'starting_lat' => $route->starting_lat,
            'starting_lng' => $route->starting_lng,
            'total_distance_meters' => $route->total_distance_meters,
            'total_duration_seconds' => $route->total_duration_seconds,
            'optimized' => $route->optimized,
            'stops' => $route->stops->map(fn ($stop) => [
                'id' => $stop->id,
                'stoppable_type' => $stop->stoppable_type,
                'stoppable_id' => $stop->stoppable_id,
                'order' => $stop->order,
                'name' => $stop->name,
                'address' => $stop->address,
                'lat' => $stop->lat,
                'lng' => $stop->lng,
                'leg_distance_meters' => $stop->leg_distance_meters,
                'leg_duration_seconds' => $stop->leg_duration_seconds,
            ])->all(),
            'created_at' => $route->created_at->toISOString(),
            'updated_at' => $route->updated_at->toISOString(),
        ];
    }
}
