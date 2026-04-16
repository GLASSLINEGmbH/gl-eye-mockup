<?php

declare(strict_types=1);

namespace Src\Presentation\LeadsManagement\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Src\Application\Bus\Contracts\QueryBusContract;
use Src\Application\Leads\Queries\ListLeadsQuery;
use Src\Application\Workspace\Services\WorkspaceService;
use Src\Presentation\LeadsManagement\Resources\LeadResource;

final class LeadSearchController extends Controller
{
    public function __construct(
        private readonly QueryBusContract $queryBus,
        private readonly WorkspaceService $workspaceService,
    ) {}

    /**
     * Search leads with minimum character requirement
     */
    public function search(Request $request): JsonResponse
    {
        $query = (string) $request->input('query', '');
        $workspaceId = $request->user()->current_workspace_id;

        // Require minimum 2 characters
        if (strlen(trim($query)) < 2) {
            return response()->json([
                'data' => [],
            ]);
        }

        $leadsQuery = new ListLeadsQuery(
            workspaceId: $workspaceId,
            search: $query,
            perPage: 10 // Limit results for dropdown
        );

        $result = $this->queryBus->ask($leadsQuery);

        return response()->json([
            'data' => LeadResource::collection($result)->resolve(),
        ]);
    }
}
