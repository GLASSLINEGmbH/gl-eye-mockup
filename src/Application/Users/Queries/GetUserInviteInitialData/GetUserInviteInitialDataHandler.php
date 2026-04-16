<?php

declare(strict_types=1);

namespace Src\Application\Users\Queries\GetUserInviteInitialData;

use Illuminate\Support\Facades\DB;
use Src\Application\Bus\QueryHandler;
use Src\Application\Users\Data\UserInviteInitialDataDTO;
use Src\Domain\Users\Repositories\UserRepositoryInterface;
use Src\Domain\Workspace\Entities\Workspace;

/**
 * Handler for GetUserInviteInitialDataQuery.
 *
 * Retrieves all metadata needed for the user invitation form.
 */
final readonly class GetUserInviteInitialDataHandler implements QueryHandler
{
    public function __construct(
        private UserRepositoryInterface $userRepository,
    ) {}

    public function handle(GetUserInviteInitialDataQuery $query): UserInviteInitialDataDTO
    {
        // Calculate stats
        $total = $this->userRepository->count();
        $active = $this->userRepository->count('active');
        $inactive = $this->userRepository->count('inactive');

        // Get valid invitations
        $invitations = \Src\Domain\Users\Entities\Invitation::where('expires_at', '>', now())
            ->latest()
            ->get();

        $pendingInvitationsCount = $invitations->count();

        // Get available options
        $availableRoles = $this->userRepository->getAvailableRoles();
        $availablePositions = $this->userRepository->getAvailablePositions();
        $availableWorkspaces = $this->getAvailableWorkspaces();
        $availableDepartments = $this->getAvailableDepartments();
        $availableRegions = DB::table('regions')
            ->join('countries', 'countries.id', '=', 'regions.country_id')
            ->join('workspaces', 'workspaces.country_id', '=', 'countries.id')
            ->select('regions.id', 'regions.name', 'regions.country_id')
            ->orderBy('countries.name')
            ->orderBy('regions.name')
            ->get()
            ->toArray();
        $availableCountries = DB::table('countries')
            ->join('workspaces', 'workspaces.country_id', '=', 'countries.id')
            ->select('countries.id', 'countries.name', 'countries.code')
            ->orderBy('countries.name')
            ->get()
            ->toArray();

        return new UserInviteInitialDataDTO(
            stats: [
                'total' => $total,
                'active' => $active,
                'inactive' => $inactive,
                'pending_invitations' => $pendingInvitationsCount,
            ],
            availableRoles: $availableRoles,
            availablePositions: $availablePositions,
            availableWorkspaces: $availableWorkspaces,
            availableDepartments: $availableDepartments,
            availableRegions: $availableRegions,
            availableCountries: $availableCountries,
            availableLocales: ['de', 'en', 'ro', 'pl', 'bg', 'ru', 'fr', 'cs', 'it', 'ka'],
            expiryOptions: [7, 30, 90, 365],
            defaults: [
                'locale' => 'de',
                'roles' => ['user'],
            ],
            invitations: $invitations->toArray(),
        );
    }

    /**
     * Get available workspaces for dropdown.
     */
    private function getAvailableWorkspaces(): array
    {
        return Workspace::query()
            ->with(['country:id,name,code'])
            ->select(['id', 'name', 'slug', 'country_id'])
            ->orderBy('name')
            ->get()
            ->map(fn ($ws) => [
                'id' => $ws->id,
                'name' => $ws->name,
                'code' => $ws->slug,
                'country_id' => $ws->country_id,
                'country' => [
                    'name' => $ws->country->name ?? '',
                    'iso2' => $ws->country->code ?? '',
                ],
            ])
            ->all();
    }

    /**
     * Get available departments for dropdown.
     */
    private function getAvailableDepartments(): array
    {
        // Mock departments for now until Department entity is implemented
        return [
            [
                'id' => 1,
                'name' => 'Sales',
                'code' => 'SALES',
                'roles' => ['sales_representative'],
            ],
            [
                'id' => 2,
                'name' => 'IT & Engineering',
                'code' => 'IT',
                'roles' => ['admin', 'developer'],
            ],
            [
                'id' => 3,
                'name' => 'Human Resources',
                'code' => 'HR',
                'roles' => ['hr_manager'],
            ],
            [
                'id' => 4,
                'name' => 'Management',
                'code' => 'MGMT',
                'roles' => ['manager'],
            ],
        ];
    }
}
