<?php

declare(strict_types=1);

namespace Src\Presentation\Shared\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ValidateWorkspaceAccess
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return $next($request);
        }

        // If user is super admin, they can access anything
        if ($user->can('*')) {
            return $next($request);
        }

        $activeWorkspaceId = $user->getActiveWorkspaceId();

        // If no active active workspace is set, we might want to skip or redirect to a selector
        if (! $activeWorkspaceId) {
            // If they have any workspaces, let's auto-set the first one if it's a GET request
            $allowedIds = $user->getAllowedWorkspaceIds();

            if (! empty($allowedIds)) {
                $user->setActiveWorkspace($allowedIds[0]);

                return $next($request);
            }

            // If they have NO workspaces assigned, and they aren't super admin, this is a problem.
            // But maybe some routes don't need a workspace.
            return $next($request);
        }

        if (! $user->hasWorkspaceAccess($activeWorkspaceId)) {
            // Force them to a workspace they DO have access to
            $allowedIds = $user->getAllowedWorkspaceIds();

            if (empty($allowedIds)) {
                abort(403, 'You do not have access to any workspaces.');
            }

            $user->setActiveWorkspace($allowedIds[0]);

            return redirect()->back()->with('error', 'You do not have access to the requested workspace. Switched to your default workspace.');
        }

        return $next($request);
    }
}
