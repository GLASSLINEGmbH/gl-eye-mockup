<?php

declare(strict_types=1);

namespace Src\Application\Workspace\CommandHandlers;

use Src\Application\Bus\CommandHandler;
use Src\Application\Workspace\Commands\SetActiveWorkspaceCommand;
use Src\Domain\Shared\ValueObjects\WorkspaceId;
use Src\Domain\Users\Repositories\UserRepositoryInterface;
use Src\Domain\Users\ValueObjects\UserId;
use Src\Domain\Workspace\Entities\Workspace;
use Src\Domain\Workspace\Repositories\WorkspaceRepositoryInterface;

class SetActiveWorkspaceHandler implements CommandHandler
{
    public function __construct(
        private readonly WorkspaceRepositoryInterface $workspaceRepository,
        private readonly UserRepositoryInterface $userRepository
    ) {}

    public function handle(SetActiveWorkspaceCommand $command): Workspace
    {
        $workspace = $this->workspaceRepository->find($command->workspaceId);

        if (! $workspace) {
            throw new \DomainException('Workspace not found');
        }

        if (! $workspace->is_active) {
            throw new \DomainException('Workspace is not active');
        }

        // Check if user exists and has permission
        $user = $this->userRepository->findById(new UserId($command->userId));

        if (! $user) {
            throw new \DomainException('User not found');
        }

        if (! $user->can('*') && ! $user->workspaces()->where('workspaces.id', $command->workspaceId)->exists()) {
            throw new \DomainException('User does not have access to this workspace');
        }

        $this->userRepository->setActiveWorkspace(
            new UserId($command->userId),
            new WorkspaceId($command->workspaceId)
        );

        return $workspace;
    }
}
