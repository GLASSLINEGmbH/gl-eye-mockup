<?php

declare(strict_types=1);

namespace Src\Presentation\MapsManagement\Controllers;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Src\Application\Maps\CommandHandlers\CreateVisitHandler;
use Src\Application\Maps\CommandHandlers\DeleteVisitHandler;
use Src\Application\Maps\CommandHandlers\UpdateVisitHandler;
use Src\Application\Maps\Commands\CreateVisitCommand;
use Src\Application\Maps\Commands\DeleteVisitCommand;
use Src\Application\Maps\Commands\UpdateVisitCommand;
use Src\Domain\Customers\Entities\Customer;
use Src\Domain\Leads\Entities\Lead;
use Src\Domain\Maps\Entities\MapVisit;
use Src\Domain\Maps\Enums\VisitType;
use Src\Presentation\MapsManagement\Requests\CreateVisitRequest;

final class MapVisitController extends Controller
{
    public function __construct(
        private readonly CreateVisitHandler $createVisitHandler,
        private readonly UpdateVisitHandler $updateVisitHandler,
        private readonly DeleteVisitHandler $deleteVisitHandler,
        private readonly \Src\Application\Maps\QueryHandlers\GetPointVisitsHandler $getPointVisitsHandler,
        private readonly \Src\Application\Maps\QueryHandlers\GetVisitDetailsHandler $getVisitDetailsHandler
    ) {}

    public function index(Request $request, int $id)
    {
        $user = Auth::user();
        if (! $user) {
            abort(403);
        }

        $isCustomer = $request->route()->getName() === 'maps.customer.history';
        $visitableType = $isCustomer ? Customer::class : Lead::class;

        // Authorization Check
        if ($isCustomer) {
            $visitable = Customer::findOrFail($id);
            if (! $user->hasWorkspaceAccess($visitable->workspace_id)) {
                abort(403);
            }
        } else {
            $visitable = $visitableType::findOrFail($id);
            if (isset($visitable->workspace_id) && ! $user->hasWorkspaceAccess($visitable->workspace_id)) {
                abort(403);
            }
        }

        $query = new \Src\Application\Maps\Queries\GetPointVisitsQuery($id, $visitableType);
        $data = $this->getPointVisitsHandler->handle($query);

        return response()->json([
            'stats' => $data->stats,
            'recentVisits' => \Src\Presentation\MapsManagement\Resources\MapVisitHistoryResource::collection(
                collect($data->recentVisits)
            ),
        ]);
    }

    public function store(CreateVisitRequest $request, int $id)
    {
        $user = Auth::user();
        if (! $user) {
            abort(403);
        }

        $isCustomer = $request->route()->getName() === 'maps.customer.visit';

        if ($isCustomer) {
            $customer = Customer::findOrFail($id);
            if (! $user->hasWorkspaceAccess($customer->workspace_id)) {
                abort(403);
            }
        } else {
            Lead::findOrFail($id);
        }

        $command = new CreateVisitCommand(
            userId: $user->id,
            visitableId: $id,
            visitableType: $isCustomer ? Customer::class : Lead::class,
            visitedAt: Carbon::parse($request->input('visited_at')),
            visitedUntil: $request->input('visited_until') ? Carbon::parse($request->input('visited_until')) : null,
            protocol: $request->input('protocol'),
            externalParticipants: $request->input('external_participants'),
            participants: $request->input('participants', []),
            industryId: $request->input('industry_id'),
            boxGiven: $request->boolean('box_given', false),
            boxTypes: $request->input('box_types', []),
            visitType: VisitType::from($request->input('visit_type', 'other'))
        );

        $visit = $this->createVisitHandler->handle($command);

        $visitable = $visit->visitable;
        $visitable->load('mapData');
        $mapData = $visitable->mapData;

        return response()->json([
            'id' => $visit->id,
            'visited_at' => $visit->visited_at->toISOString(),
            'visited_until' => $visit->visited_until?->toISOString(),
            'map_visited' => $mapData->map_visited ?? $mapData->visited ?? true,
            'map_last_visited_at' => ($mapData->map_last_visited_at ?? $mapData->last_visited_at)?->toISOString(),
            'map_shape' => $mapData->map_shape ?? $mapData->shape ?? 'triangle',
        ]);
    }

    public function update(CreateVisitRequest $request, int $id)
    {
        $user = Auth::user();
        if (! $user) {
            abort(403);
        }

        $visit = MapVisit::findOrFail($id);

        $visitable = $visit->visitable;
        if ($visit->isCustomerVisit()) {
            if (! $user->hasWorkspaceAccess($visitable->workspace_id)) {
                abort(403);
            }
        }

        $command = new UpdateVisitCommand(
            visitId: $visit->id,
            userId: $user->id,
            visitedAt: Carbon::parse($request->input('visited_at')),
            visitedUntil: $request->input('visited_until') ? Carbon::parse($request->input('visited_until')) : null,
            protocol: $request->input('protocol'),
            externalParticipants: $request->input('external_participants'),
            participants: $request->input('participants', []),
            industryId: $request->input('industry_id'),
            boxGiven: $request->boolean('box_given', false),
            boxTypes: $request->input('box_types', []),
            visitType: VisitType::from($request->input('visit_type', 'other'))
        );

        $updatedVisit = $this->updateVisitHandler->handle($command);

        $visitable->refresh();
        $mapData = $visitable->mapData;

        return response()->json([
            'id' => $updatedVisit->id,
            'visited_at' => $updatedVisit->visited_at->toISOString(),
            'visited_until' => $updatedVisit->visited_until?->toISOString(),
            'map_visited' => $mapData->map_visited ?? $mapData->visited ?? false,
            'map_last_visited_at' => ($mapData->map_last_visited_at ?? $mapData->last_visited_at)?->toISOString(),
            'map_shape' => $mapData->map_shape ?? $mapData->shape ?? 'circle',
        ]);
    }

    public function show(int $id)
    {
        $user = Auth::user();
        if (! $user) {
            abort(403);
        }

        $query = new \Src\Application\Maps\Queries\GetVisitDetailsQuery($id);
        $visit = $this->getVisitDetailsHandler->handle($query);

        // Authorization check - ensure user has access to the workspace
        $visitable = $visit->visitable;
        if ($visit->isCustomerVisit()) {
            if (! $user->hasWorkspaceAccess($visitable->workspace_id)) {
                abort(403);
            }
        } elseif (isset($visitable->workspace_id) && ! $user->hasWorkspaceAccess($visitable->workspace_id)) {
            abort(403);
        }

        return response()->json([
            'visit' => new \Src\Presentation\MapsManagement\Resources\VisitDetailResource($visit),
        ]);
    }

    public function destroy(int $id)
    {
        $visit = MapVisit::findOrFail($id);

        $this->authorize('delete', $visit);

        $visitable = $visit->visitable;

        $command = new DeleteVisitCommand($id);
        $this->deleteVisitHandler->handle($command);

        // After deletion, we might want to return the updated map state for the entity
        $visitable?->refresh();
        $mapData = $visitable?->mapData;

        return response()->json([
            'success' => true,
            'id' => $id,
            'map_visited' => $mapData->map_visited ?? $mapData->visited ?? false,
            'map_last_visited_at' => ($mapData->map_last_visited_at ?? $mapData->last_visited_at)?->toISOString(),
            'map_shape' => $mapData->map_shape ?? $mapData->shape ?? 'circle',
        ]);
    }
}
