<?php

declare(strict_types=1);

namespace Src\Application\Workspace\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Src\Domain\Shared\ValueObjects\WorkspaceId;
use Src\Domain\Users\Repositories\UserRepositoryInterface;
use Src\Domain\Users\ValueObjects\UserId;
use Src\Domain\Workspace\Entities\Workspace;

class WorkspaceService
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository,
    ) {}

    public function getUserWorkspaces(): Collection
    {
        // #region agent log
        // #endregion
        $user = Auth::user();

        if (! $user) {
            // #region agent log

            // #endregion
            return collect();
        }

        // Ensure workspaces relationship is loaded
        if (! $user->relationLoaded('workspaces')) {
            $user->load('workspaces');
        }

        // #region agent log
        // #endregion

        // Get workspaces the user is allowed to access
        $query = $user->can('*')
            ? Workspace::query()
            : $user->workspaces();

        $userWorkspaces = $query->with(['country.currency'])
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        // #region agent log
        // #endregion

        return $userWorkspaces;
    }

    public function getWorkspaceById(int $id): ?Workspace
    {
        return Workspace::with(['country.currency'])->find($id);
    }

    public function switchWorkspace(int $workspaceId): Workspace
    {
        $user = Auth::user();

        if (! $user) {
            throw new \DomainException('User not authenticated');
        }

        $workspace = $this->getWorkspaceById($workspaceId);

        if (! $workspace) {
            throw new \DomainException('Workspace not found');
        }

        if (! $workspace->is_active) {
            throw new \DomainException('Workspace is not active');
        }

        // Verify user has access to this workspace
        if (! $user->can('*') && ! $user->workspaces()->where('workspace_id', $workspaceId)->exists()) {
            throw new \DomainException('User does not have access to this workspace');
        }

        // Update user's active workspace preference
        $this->userRepository->setActiveWorkspace(
            new UserId($user->id),
            new WorkspaceId($workspaceId)
        );

        // Refresh the user model to get updated preference
        $user->refresh();

        return $workspace;
    }

    public function getActiveWorkspace(): ?Workspace
    {
        $user = Auth::user();

        if (! $user) {
            return null;
        }

        // Ensure preference relationship is loaded
        if (! $user->relationLoaded('preference')) {
            $user->load('preference');
        }

        // Get active workspace from user preferences
        $activeWorkspaceId = $user->getActiveWorkspaceId();

        if ($activeWorkspaceId) {
            $workspace = $this->getWorkspaceById($activeWorkspaceId);
            if ($workspace && $workspace->is_active) {
                // Verify user still has access to this workspace
                if ($user->can('*') || $user->workspaces()->where('workspace_id', $activeWorkspaceId)->exists()) {
                    return $workspace;
                }
            }
        }

        // Fallback to first assigned workspace
        $firstWorkspace = $this->getUserWorkspaces()->first();
        if ($firstWorkspace) {
            // Set it as active
            $this->userRepository->setActiveWorkspace(
                new UserId($user->id),
                new WorkspaceId($firstWorkspace->id)
            );
            // Refresh to get updated preference
            $user->refresh();

            return $firstWorkspace;
        }

        return null;
    }
}
