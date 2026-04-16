<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Src\Application\Workspace\Services\WorkspaceService;
use Src\Presentation\WorkspaceManagement\Resources\WorkspaceResource;
use Symfony\Component\HttpFoundation\Response;

class ShareWorkspaceData
{
    public function __construct(
        private readonly WorkspaceService $workspaceService
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        // #region agent log
        file_put_contents('c:\\glassline\\catalog_project\\.cursor\\debug.log', json_encode(['sessionId' => 'debug-session', 'runId' => 'run1', 'hypothesisId' => 'H3', 'location' => 'ShareWorkspaceData.php:18', 'message' => 'ShareWorkspaceData middleware executing', 'data' => ['userId' => $request->user()?->id], 'timestamp' => time() * 1000])."\n", FILE_APPEND);
        // #endregion

        // Evaluate workspace data immediately (not as closure) so it's available to Inertia
        $active = $this->workspaceService->getActiveWorkspace();
        $all = $this->workspaceService->getUserWorkspaces();

        // Eager load relationships
        if ($active) {
            $active->load(['country.currency']);
        }
        if ($all) {
            $all->load(['country.currency']);
        }

        // #region agent log
        file_put_contents('c:\\glassline\\catalog_project\\.cursor\\debug.log', json_encode(['sessionId' => 'debug-session', 'runId' => 'run1', 'hypothesisId' => 'H3', 'location' => 'ShareWorkspaceData.php:26', 'message' => 'Workspace data prepared', 'data' => ['activeWorkspaceId' => $active?->id, 'availableCount' => $all->count(), 'availableIds' => $all->pluck('id')->toArray()], 'timestamp' => time() * 1000])."\n", FILE_APPEND);
        // #endregion

        Inertia::share([
            'workspace' => [
                'active' => $active ? (new WorkspaceResource($active))->toArray($request) : null,
                'available' => WorkspaceResource::collection($all)->toArray($request),
            ],
        ]);

        return $next($request);
    }
}
