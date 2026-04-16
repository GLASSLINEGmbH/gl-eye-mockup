<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that's loaded on the first page visit.
     *
     * @see https://inertiajs.com/server-side-setup#root-template
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determines the current asset version.
     *
     * @see https://inertiajs.com/asset-versioning
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    public function __construct(
        private readonly \Src\Application\Workspace\Services\WorkspaceService $workspaceService,
        private readonly \Src\Domain\Authorization\Contracts\PermissionResolverInterface $permissionResolver
    ) {}

    /**
     * Define the props that are shared by default.
     *
     * @see https://inertiajs.com/shared-data
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        $user = $request->user();
        $authUser = null;

        if ($user) {
            $user->loadMissing(['roles', 'preference']);
            $authUser = array_merge($user->toArray(), [
                'current_workspace_id' => $user->getCurrentWorkspaceIdAttribute(),
                'active_workspace_id' => $user->getActiveWorkspaceId(),
            ]);
        }

        // Get workspace data (relationships are already eager-loaded in the service)
        $activeWorkspace = $this->workspaceService->getActiveWorkspace();
        $userWorkspaces = $this->workspaceService->getUserWorkspaces();

        return [
            ...parent::share($request),
            'csrf_token' => csrf_token(),
            'name' => config('app.name'),
            'auth' => [
                'user' => $authUser,
                'can' => $user ? $this->permissionResolver->getAllPermissionsForUser($user->id) : [],
            ],
            'workspace' => [
                'active' => $activeWorkspace ? (new \Src\Presentation\WorkspaceManagement\Resources\WorkspaceResource($activeWorkspace))->resolve() : null,
                'available' => \Src\Presentation\WorkspaceManagement\Resources\WorkspaceResource::collection($userWorkspaces)->resolve(),
            ],
            'locale' => $user?->locale ?? 'de',
            'availableLocales' => ['de', 'en', 'ro', 'pl', 'bg', 'ru', 'fr', 'cs', 'it', 'ka', 'sr'],
            'sidebarOpen' => ! $request->hasCookie('sidebar_state') || $request->cookie('sidebar_state') === 'true',
            'ai' => [
                'configured' => filled(config('services.openai.key')),
                'model' => config('services.openai.model', 'gpt-4.1-mini'),
            ],

            'flash' => [
                'success' => $request->session()->pull('success'),
                'error' => $request->session()->pull('error'),
                'warning' => $request->session()->pull('warning'),
                'info' => $request->session()->pull('info'),
                'message' => $request->session()->pull('message'),
            ],
        ];
    }
}
