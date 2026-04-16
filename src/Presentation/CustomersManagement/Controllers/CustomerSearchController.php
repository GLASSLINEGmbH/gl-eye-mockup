<?php

declare(strict_types=1);

namespace Src\Presentation\CustomersManagement\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Src\Application\Bus\Contracts\QueryBusContract;
use Src\Application\Customers\Queries\ListCustomers\ListCustomersQuery;
use Src\Application\Workspace\Services\WorkspaceService;
use Src\Presentation\CustomersManagement\Resources\CustomerResource;

final class CustomerSearchController extends Controller
{
    public function __construct(
        private readonly QueryBusContract $queryBus,
        private readonly WorkspaceService $workspaceService,
    ) {}

    /**
     * Search customers with minimum character requirement
     */
    public function search(Request $request): JsonResponse
    {
        $query = (string) $request->input('query', '');

        // Require minimum 2 characters, otherwise return suggestions
        if (strlen(trim($query)) < 2) {
            $activeWorkspace = $this->workspaceService->getActiveWorkspace();

            $suggestionQuery = new ListCustomersQuery(
                workspaceId: $activeWorkspace->id,
                suggested: true
            );

            $suggestions = $this->queryBus->ask($suggestionQuery);

            return response()->json([
                'data' => CustomerResource::collection($suggestions)->resolve(),
                'message' => 'Suggested customers',
                'is_suggestion' => true,
            ]);
        }

        $activeWorkspace = $this->workspaceService->getActiveWorkspace();

        $customersQuery = new ListCustomersQuery(
            workspaceId: $activeWorkspace->id,
            search: $query
        );

        $result = $this->queryBus->ask($customersQuery);

        return response()->json([
            'data' => CustomerResource::collection($result)->resolve(),
        ]);
    }
}
