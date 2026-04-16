<?php

declare(strict_types=1);

namespace Src\Application\Users\Queries\ListUsers;

use Src\Application\Bus\QueryHandler;
use Src\Application\Users\Data\UserDTO;
use Src\Application\Users\Data\UserListDTO;
use Src\Domain\Users\Repositories\UserRepositoryInterface;

/**
 * Handler for ListUsersQuery.
 *
 * Retrieves a paginated list of users with optional filtering.
 */
final readonly class ListUsersHandler implements QueryHandler
{
    public function __construct(
        private UserRepositoryInterface $userRepository,
    ) {}

    public function handle(ListUsersQuery $query): UserListDTO
    {
        // Build filters array
        $filters = $query->filters;

        if ($query->search !== null && $query->search !== '') {
            $filters['search'] = $query->search;
        }

        if ($query->status !== null) {
            $filters['status'] = $query->status;
        }

        if ($query->role !== null) {
            $filters['role'] = $query->role;
        }

        if ($query->departmentId !== null) {
            $filters['department_id'] = $query->departmentId;
        }

        // Fetch paginated results from repository
        $result = $this->userRepository->findPaginated(
            page: $query->page,
            perPage: $query->perPage,
            filters: $filters,
            sortBy: $query->sortBy,
            sortDirection: $query->sortDirection,
        );

        // Transform domain entities to DTOs
        $userDTOs = array_map(
            function ($user) {
                $workspaceIds = array_map(
                    static fn ($ws) => $ws->value(),
                    $this->userRepository->getAssignedWorkspaces(
                        new \Src\Domain\Users\ValueObjects\UserId($user->id)
                    )
                );

                // Ensure roles are loaded for DTO conversion
                if (! $user->relationLoaded('roles')) {
                    $user->load('roles');
                }

                return UserDTO::fromEntity($user, $workspaceIds);
            },
            $result['data']
        );

        // Gather metadata for dropdowns and stats
        $metadata = [
            'stats' => [
                'total' => $this->userRepository->count(),
                'active' => $this->userRepository->count('active'),
                'inactive' => $this->userRepository->count('inactive'),
                'pending_invitations' => 0, // TODO: Implement invitation repository
            ],
            'availableRoles' => $this->userRepository->getAvailableRoles(),
            'availablePositions' => $this->userRepository->getAvailablePositions(),
        ];

        return new UserListDTO(
            users: $userDTOs,
            total: $result['total'],
            perPage: $result['perPage'],
            currentPage: $result['currentPage'],
            lastPage: $result['lastPage'],
            metadata: $metadata,
        );
    }
}
