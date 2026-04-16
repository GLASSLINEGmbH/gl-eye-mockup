<?php

declare(strict_types=1);

namespace Src\Application\Users\Queries\GetUser;

use Src\Application\Bus\QueryHandler;
use Src\Application\Users\Data\UserDTO;
use Src\Domain\Users\Exceptions\UserNotFoundException;
use Src\Domain\Users\Repositories\UserRepositoryInterface;

/**
 * Handler for GetUserQuery.
 *
 * Retrieves a single user by their ID.
 */
final readonly class GetUserHandler implements QueryHandler
{
    public function __construct(
        private UserRepositoryInterface $userRepository,
    ) {}

    public function handle(GetUserQuery $query): UserDTO
    {
        $user = $this->userRepository->findById($query->userId);

        if ($user === null) {
            throw new UserNotFoundException($query->userId);
        }

        // Get additional data for DTO
        $workspaceIds = array_map(
            static fn ($ws) => $ws->value(),
            $this->userRepository->getAssignedWorkspaces($query->userId)
        );

        return UserDTO::fromEntity(
            user: $user,
            workspaceIds: $workspaceIds,
        );
    }
}
