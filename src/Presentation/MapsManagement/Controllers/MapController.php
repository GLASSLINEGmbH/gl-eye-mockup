<?php

declare(strict_types=1);

namespace Src\Presentation\MapsManagement\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response as InertiaResponse;
use Src\Application\Maps\CommandHandlers\UpdateMapFieldsHandler;
use Src\Application\Maps\Commands\UpdateMapFieldsCommand;
use Src\Application\Maps\Queries\GetMapDataQuery;
use Src\Application\Maps\Queries\GetMapFiltersQuery;
use Src\Application\Maps\Queries\GetMapInitialDataQuery;
use Src\Application\Maps\Queries\GetMapPointDetailsQuery;
use Src\Application\Maps\Queries\GetSellerActivityQuery;
use Src\Application\Maps\QueryHandlers\GetMapDataHandler;
use Src\Application\Maps\QueryHandlers\GetMapFiltersHandler;
use Src\Application\Maps\QueryHandlers\GetMapInitialDataHandler;
use Src\Application\Maps\QueryHandlers\GetMapPointDetailsHandler;
use Src\Application\Maps\QueryHandlers\GetSellerActivityHandler;
use Src\Application\Offer\Services\OfferService;
use Src\Domain\Analytics\ValueObjects\DateRange;
use Src\Domain\Customers\Entities\Customer;
use Src\Domain\Leads\Entities\Lead;
use Src\Domain\Maps\ValueObjects\MapBounds;
use Src\Domain\Shared\ValueObjects\WorkspaceId;
use Src\Presentation\MapsManagement\Requests\UpdateMapFieldsRequest;

final class MapController
{
    public function __construct(
        private readonly GetMapDataHandler $mapDataHandler,
        private readonly GetMapPointDetailsHandler $mapPointDetailsHandler,
        private readonly UpdateMapFieldsHandler $updateMapFieldsHandler,
        private readonly GetMapInitialDataHandler $mapInitialDataHandler,
        private readonly GetMapFiltersHandler $mapFiltersHandler,
        private readonly GetSellerActivityHandler $sellerActivityHandler,
        private readonly OfferService $offerService
    ) {}

    public function index(Request $request): InertiaResponse
    {
        $user = Auth::user();
        if (! $user) {
            abort(403);
        }

        $workspaceId = $user->current_workspace_id ?? $user->getAllowedWorkspaceIds()[0] ?? 1;
        $workspaceIdVo = new WorkspaceId($workspaceId);

        // Permission Check: If user cannot view all, restrict to own assignments
        // Map Visibility: Sales Reps are restricted to their own assignments/territory
        // even if they have global 'view-any' permissions for the list view.
        $isAdmin = $user->hasAnyRole(['Super Admin', 'Admin']);

        $restrictCustomersToUserId = $isAdmin ? null : $user->id;
        $restrictLeadsToUserId = $isAdmin ? null : $user->id;

        $initialData = $this->mapInitialDataHandler->handle(new GetMapInitialDataQuery(
            $workspaceIdVo,
            $restrictCustomersToUserId,
            $restrictLeadsToUserId
        ));

        \Illuminate\Support\Facades\Log::info('MapController Debug', [
            'user_id' => $user->id,
            'can_view_any_customers' => $user->can('customers.view-any'),
            'restrict_customers' => $restrictCustomersToUserId,
            'initial_counts' => $initialData['counts'],
        ]);

        $filters = $this->mapFiltersHandler->handle(new GetMapFiltersQuery($workspaceIdVo));

        return Inertia::render('Maps/Index', [
            'mapData' => [
                'customers' => [],
                'leads' => [],
                'total_customers' => $initialData['counts']['total_customers'],
                'total_leads' => $initialData['counts']['total_leads'],
                'loaded_customers' => 0,
                'loaded_leads' => 0,
            ],
            'filters' => $filters,
            'industries' => $initialData['industries'],
            'users' => $initialData['users'],
            'googleMapsApiKey' => config('services.google_maps.key'),
            'googleMapsMapId' => config('services.google_maps.map_id'),
        ]);
    }

    public function loadMapData(Request $request)
    {
        // Raw SQL path uses ~76MB for 38K points (vs 500MB+ with Eloquent)
        ini_set('memory_limit', '256M');

        $user = Auth::user();
        if (! $user) {
                abort(403);
            }

            try {
                $workspaceId = $user->current_workspace_id ?? $user->getAllowedWorkspaceIds()[0] ?? 1;
                $limit = (int) $request->input('limit', 100000);

                // Permission Check: Sales Reps are restricted to their own assignments/territory
                $isAdmin = $user->hasAnyRole(['Super Admin', 'Admin']);

                $restrictCustomersToUserId = $isAdmin ? null : $user->id;
                $restrictLeadsToUserId = $isAdmin ? null : $user->id;

                $query = new GetMapDataQuery(
                    workspaceId: new WorkspaceId($workspaceId),
                    limit: $limit,
                    isLite: true,
                    restrictCustomersToUserId: $restrictCustomersToUserId,
                    restrictLeadsToUserId: $restrictLeadsToUserId,
                );

                $mapData = $this->mapDataHandler->handle($query);

                // Raw handler returns plain arrays — no conversion needed
                return response()->json([
                    'mapData' => $mapData,
                ]);
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::error('Map data loading error: '.$e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'request' => $request->all(),
            ]);

            return response()->json([
                'error' => 'Failed to load map data',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function updateCustomer(UpdateMapFieldsRequest $request, int $id)
    {
        $user = Auth::user();
        if (! $user) {
            abort(403);
        }

        $customer = Customer::findOrFail($id);

        if (! $user->hasWorkspaceAccess($customer->workspace_id)) {
            abort(403);
        }

        $command = new UpdateMapFieldsCommand(
            entityId: $id,
            entityType: 'customer',
            mapVisited: $request->has('map_visited') ? $request->boolean('map_visited') : null,
            mapLastVisitedAt: $request->has('map_last_visited_at') && $request->input('map_last_visited_at')
            ? Carbon::parse($request->input('map_last_visited_at'))
            : null,
            mapNotes: $request->input('map_notes'),
            industryId: $request->input('industry_id')
        );

        $updatedCustomer = $this->updateMapFieldsHandler->handle($command);
        $updatedCustomer->load('mapData');

        return response()->json([
            'id' => $updatedCustomer->id,
            'map_visited' => $updatedCustomer->mapData?->map_visited,
            'map_last_visited_at' => $updatedCustomer->mapData?->map_last_visited_at?->toISOString(),
            'map_shape' => $updatedCustomer->mapData?->map_shape,
            'map_notes' => $updatedCustomer->mapData?->map_notes,
            'industry_id' => $updatedCustomer->industry_id,
            'industry' => $updatedCustomer->industry?->name,
        ]);
    }

    public function updateLead(UpdateMapFieldsRequest $request, int $id)
    {
        $user = Auth::user();
        if (! $user) {
            abort(403);
        }

        $lead = Lead::findOrFail($id);

        $command = new UpdateMapFieldsCommand(
            entityId: $id,
            entityType: 'lead',
            mapVisited: $request->has('map_visited') ? $request->boolean('map_visited') : null,
            mapLastVisitedAt: $request->has('map_last_visited_at') && $request->input('map_last_visited_at')
            ? Carbon::parse($request->input('map_last_visited_at'))
            : null,
            mapNotes: $request->input('map_notes')
        );

        $updatedLead = $this->updateMapFieldsHandler->handle($command);
        $updatedLead->load('mapData');

        return response()->json([
            'id' => $updatedLead->id,
            'map_visited' => $updatedLead->mapData?->visited,
            'map_last_visited_at' => $updatedLead->mapData?->last_visited_at?->toISOString(),
            'map_shape' => $updatedLead->mapData?->shape,
            'map_notes' => $updatedLead->mapData?->notes,
        ]);
    }

    public function getOffers(Request $request, int $id)
    {
        $user = Auth::user();
        if (! $user) {
            abort(403);
        }

        $customer = Customer::findOrFail($id);
        if (! $user->hasWorkspaceAccess($customer->workspace_id)) {
            abort(403);
        }

        $offers = $this->offerService->getAllOffers(customerId: $id)
            ->map(fn ($offer) => [
                'id' => $offer->id,
                'offer_no' => $offer->offer_no,
                'title' => $offer->title,
                'status' => $offer->status,
                'total' => (float) $offer->total,
                'created_at' => $offer->created_at->toISOString(),
                'user_name' => $offer->user->name ?? null,
            ]);

        return response()->json([
            'offers' => $offers,
            'total' => $offers->count(),
        ]);
    }

    public function getPointDetails(int $id, string $type)
    {
        $query = new GetMapPointDetailsQuery($id, $type);

        return response()->json($this->mapPointDetailsHandler->handle($query));
    }

    public function getMyActivity(Request $request, ?int $userId = null)
    {
        $user = Auth::user();
        if (! $user) {
            abort(403);
        }

        // If userId is provided, ensure the current user has permission to view it (e.g. same workspace)
        // For now, we assume if they can access the workspace, they can see the activity
        $targetUserId = $userId ?? $user->id;

        $workspaceId = $user->getActiveWorkspaceId() ?? $user->getAllowedWorkspaceIds()[0] ?? 1;

        if ($targetUserId !== $user->id && $user->hasAnyRole(['Super Admin', 'Admin'])) {
            $hasVisitsInActiveWorkspace = \Illuminate\Support\Facades\DB::table('map_visits')
                ->where('map_visits.user_id', $targetUserId)
                ->where(function ($query) use ($workspaceId) {
                    $query->whereExists(function ($subQuery) use ($workspaceId) {
                        $subQuery->select(\Illuminate\Support\Facades\DB::raw(1))
                            ->from('customers')
                            ->whereColumn('customers.id', 'map_visits.visitable_id')
                            ->where('map_visits.visitable_type', 'Src\\Domain\\Customers\\Entities\\Customer')
                            ->where('customers.workspace_id', $workspaceId);
                    })->orWhereExists(function ($subQuery) use ($workspaceId) {
                        $subQuery->select(\Illuminate\Support\Facades\DB::raw(1))
                            ->from('leads')
                            ->whereColumn('leads.id', 'map_visits.visitable_id')
                            ->where('map_visits.visitable_type', 'Src\\Domain\\Leads\\Entities\\Lead')
                            ->where('leads.workspace_id', $workspaceId);
                    });
                })
                ->exists();

            if (! $hasVisitsInActiveWorkspace) {
                $fallbackWorkspaceId = \Illuminate\Support\Facades\DB::table('map_visits')
                    ->leftJoin('customers', function ($join) {
                        $join->on('map_visits.visitable_id', '=', 'customers.id')
                            ->where('map_visits.visitable_type', 'Src\\Domain\\Customers\\Entities\\Customer');
                    })
                    ->leftJoin('leads', function ($join) {
                        $join->on('map_visits.visitable_id', '=', 'leads.id')
                            ->where('map_visits.visitable_type', 'Src\\Domain\\Leads\\Entities\\Lead');
                    })
                    ->where('map_visits.user_id', $targetUserId)
                    ->whereIn(\Illuminate\Support\Facades\DB::raw('COALESCE(customers.workspace_id, leads.workspace_id)'), $user->getAllowedWorkspaceIds())
                    ->selectRaw('COALESCE(customers.workspace_id, leads.workspace_id) as workspace_id, COUNT(*) as total')
                    ->groupBy('workspace_id')
                    ->orderByDesc('total')
                    ->value('workspace_id');

                if ($fallbackWorkspaceId) {
                    $workspaceId = (int) $fallbackWorkspaceId;
                }
            }
        }

        $dateRange = null;
        if ($request->has('start') && $request->has('end')) {
            $dateRange = DateRange::fromDates($request->input('start'), $request->input('end'));
        } elseif ($request->has('preset')) {
            $dateRange = DateRange::fromPreset($request->input('preset'));
        } else {
            $dateRange = DateRange::last30Days();
        }

        $query = new GetSellerActivityQuery(
            workspaceId: new WorkspaceId($workspaceId),
            userId: $targetUserId,
            page: (int) $request->input('page', 1),
            perPage: (int) $request->input('per_page', 20),
            dateRange: $dateRange
        );

        return response()->json($this->sellerActivityHandler->handle($query));
    }

    public function getGlobalActivity(Request $request)
    {
        $user = Auth::user();
        if (! $user) {
            abort(403);
        }

        $workspaceId = $user->current_workspace_id ?? $user->getAllowedWorkspaceIds()[0] ?? 1;
        $isExternal = $request->boolean('is_external');

        $dateRange = null;
        if ($request->has('start') && $request->has('end')) {
            $dateRange = DateRange::fromDates($request->input('start'), $request->input('end'));
        } elseif ($request->has('preset')) {
            $dateRange = DateRange::fromPreset($request->input('preset'));
        } else {
            $dateRange = DateRange::last30Days();
        }

        // We can reuse the repository directly here as we don't have a specific handler for this yet
        // and it returns the array structure ready for JSON response
        $data = app(\Src\Domain\Maps\Repositories\MapAnalyticsRepositoryInterface::class)->getGlobalActivity(
            workspaceId: $workspaceId,
            isExternal: $isExternal,
            page: (int) $request->input('page', 1),
            perPage: (int) $request->input('per_page', 20),
            dateRange: $dateRange
        );

        return response()->json($data);
    }
}
