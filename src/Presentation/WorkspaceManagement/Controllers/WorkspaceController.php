<?php

declare(strict_types=1);

namespace Src\Presentation\WorkspaceManagement\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Src\Application\Bus\Contracts\CommandBusContract;
use Src\Application\Bus\Contracts\QueryBusContract;
use Src\Application\Workspace\Commands\SetActiveWorkspaceCommand;
use Src\Application\Workspace\Queries\GetAllWorkspacesQuery;

class WorkspaceController extends Controller
{
    public function __construct(
        private readonly CommandBusContract $commandBus,
        private readonly QueryBusContract $queryBus
    ) {}

    public function index()
    {
        $workspaces = $this->queryBus->dispatch(new GetAllWorkspacesQuery);

        return response()->json([
            'data' => $workspaces,
        ]);
    }

    public function switch(Request $request)
    {
        $workspaceId = $request->integer('workspace_id');

        // Note: The permission check is also inside the CommandHandler as a domain rule.
        // We can keep it here for early feedback or rely on the handler's exception.
        // For strict clean architecture, we usually rely on the Handler/Domain.
        // However, for UX, catching the exception or checking permissions is fine.
        // Let's rely on the handler's check since we duplicated the logic there.

        try {
            $this->commandBus->dispatch(new SetActiveWorkspaceCommand(
                workspaceId: $workspaceId,
                userId: (int) $request->user()->id
            ));
        } catch (\DomainException $e) {
            abort(403, $e->getMessage());
        }

        return redirect()->back();
    }
}
