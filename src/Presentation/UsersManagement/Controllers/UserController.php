<?php

declare(strict_types=1);

namespace Src\Presentation\UsersManagement\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response as InertiaResponse;
use Src\Application\Bus\Contracts\CommandBusContract;
use Src\Application\Bus\Contracts\QueryBusContract;
use Src\Application\Users\Commands\CreateUser\CreateUserCommand;
use Src\Application\Users\Commands\DeactivateUser\DeactivateUserCommand;
use Src\Application\Users\Commands\DeleteUser\DeleteUserCommand;
use Src\Application\Users\Commands\RestoreUser\RestoreUserCommand;
use Src\Application\Users\Commands\UpdateUser\UpdateUserCommand;
use Src\Application\Users\Data\CreateUserData;
use Src\Application\Users\Data\UpdateUserData;
use Src\Application\Users\Queries\GetUser\GetUserQuery;
use Src\Application\Users\Queries\GetUserInviteInitialData\GetUserInviteInitialDataQuery;
use Src\Application\Users\Queries\ListUsers\ListUsersQuery;
use Src\Domain\Users\Entities\User;
use Src\Domain\Users\ValueObjects\UserId;
use Src\Presentation\UsersManagement\Requests\StoreUserRequest;
use Src\Presentation\UsersManagement\Requests\UpdateUserRequest;
use Src\Presentation\UsersManagement\Resources\UserResource;
use Src\Presentation\UsersManagement\Resources\UsersIndexResource;

/**
 * Controller for user management.
 *
 * Handles listing, viewing, creating, updating, and managing users.
 * Follows Clean Architecture - all data operations through Query/Command buses.
 */
final class UserController extends Controller
{
    public function __construct(
        private readonly QueryBusContract $queryBus,
        private readonly CommandBusContract $commandBus,
        private readonly \Src\Domain\Users\Repositories\UserRepositoryInterface $userRepository,
    ) {}

    /**
     * Display a listing of users.
     */
    public function index(Request $request): InertiaResponse
    {
        $query = new ListUsersQuery(
            page: (int) $request->input('page', 1),
            perPage: (int) $request->input('per_page', 20),
            search: $request->input('search'),
            status: $request->input('status'),
            role: $request->input('role'),
            departmentId: $request->filled('department_id') ? (int) $request->input('department_id') : null,
            sortBy: $request->input('sort_by', 'name'),
            sortDirection: $request->input('sort_direction', 'asc'),
        );

        $result = $this->queryBus->ask($query);

        // Note: UsersIndexResource may need refactoring if it requires repository
        $resource = UsersIndexResource::fromResult(
            result: $result,
            request: $request,
            can: [
                'create' => Auth::user()?->can('create', User::class) ?? false,
                'manage' => Auth::user()?->can('viewAny', User::class) ?? false,
            ],
        );

        return Inertia::render('Users/Index', $resource->toArray($request));
    }

    /**
     * Display the specified user.
     */
    public function show(User $user): InertiaResponse
    {
        $query = new GetUserQuery(new UserId($user->id));
        $userDTO = $this->queryBus->ask($query);

        return Inertia::render('Users/Show', [
            'user' => UserResource::make($userDTO)->resolve(),
            'canEdit' => Auth::user()?->can('update', $user) ?? false,
            'canManage' => Auth::user()?->can('create', User::class) ?? false,
            // Options for editing
            'availableRoles' => fn () => $this->userRepository->getAvailableRoles(),
            'availablePositions' => fn () => $this->userRepository->getAvailablePositions(),
            'availableWorkspaces' => fn () => $this->getAvailableWorkspaces(),
            'availableDepartments' => fn () => $this->getAvailableDepartments(),
            'availableLocales' => ['de', 'en', 'ro', 'pl', 'bg', 'ru', 'fr', 'cs', 'it', 'ka'],
            'availableRegions' => fn () => DB::table('regions')
                ->join('countries', 'countries.id', '=', 'regions.country_id')
                ->join('workspaces', 'workspaces.country_id', '=', 'countries.id')
                ->select('regions.id', 'regions.name', 'regions.country_id')
                ->orderBy('countries.name')
                ->orderBy('regions.name')
                ->get(),
            'availableCountries' => fn () => DB::table('countries')
                ->join('workspaces', 'workspaces.country_id', '=', 'countries.id')
                ->select('countries.id', 'countries.name', 'countries.code')
                ->orderBy('countries.name')
                ->get(),
        ]);
    }

    /**
     * Display the invite user form.
     */
    public function invite(): InertiaResponse
    {
        $query = new GetUserInviteInitialDataQuery;
        $initialData = $this->queryBus->ask($query);

        return Inertia::render('Users/Invite', $initialData->toArray());
    }

    /**
     * Store a newly created user.
     */
    public function store(StoreUserRequest $request): RedirectResponse
    {
        // Direct storage only creates active users with passwords

        $data = new CreateUserData(
            name: $request->validated('name'),
            lastName: $request->validated('last_name'),
            email: $request->validated('email'),
            password: $request->validated('password'),
            roles: $request->validated('roles', []),
            workspaceIds: $request->validated('workspace_ids', []),
            departmentId: $request->validated('department_id'),
            position: $request->validated('position'),
            locale: $request->validated('locale') ?? 'de',
            receiveNotifications: $request->validated('receive_notifications', true),
        );

        $command = new CreateUserCommand($data);
        $user = $this->commandBus->dispatch($command);

        return redirect()
            ->route('users.show', ['user' => $user->id])
            ->with('success', __('User created successfully.'));
    }

    /**
     * Update the specified user.
     */
    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        $data = new UpdateUserData(
            userId: $user->id,
            name: $request->validated('name'),
            lastName: $request->validated('last_name'),
            email: $request->validated('email'),
            roles: $request->validated('roles'),
            workspaceIds: $request->validated('workspace_ids'),
            departmentId: $request->validated('department_id'),
            position: $request->validated('position'),
            locale: $request->validated('locale'),
            accessToLeads: $request->validated('access_to_leads'),
            territories: $request->validated('territory_ids'),
        );

        $command = new UpdateUserCommand($data);
        $this->commandBus->dispatch($command);

        return redirect()
            ->route('users.show', ['user' => $user->id])
            ->with('success', __('messages.user.updated'));
    }

    /**
     * Deactivate the specified user.
     */
    public function deactivate(User $user): RedirectResponse
    {
        $command = new DeactivateUserCommand(new UserId($user->id));
        $this->commandBus->dispatch($command);

        return redirect()
            ->route('users.show', ['user' => $user->id])
            ->with('success', __('messages.user.deactivated'));
    }

    /**
     * Restore a deactivated user.
     */
    public function restore(User $user): RedirectResponse
    {
        $command = new RestoreUserCommand(new UserId($user->id));
        $this->commandBus->dispatch($command);

        return redirect()
            ->route('users.show', ['user' => $user->id])
            ->with('success', __('messages.user.restored'));
    }

    /**
     * Remove the specified user.
     */
    public function destroy(User $user): RedirectResponse
    {
        $command = new DeleteUserCommand(new UserId($user->id));
        $this->commandBus->dispatch($command);

        return redirect()
            ->route('users.index')
            ->with('success', __('messages.user.deleted'));
    }

    /**
     * Get available workspaces for dropdown.
     */
    private function getAvailableWorkspaces(): array
    {
        return \Src\Domain\Workspace\Entities\Workspace::query()
            ->with(['country:id,name,code'])
            ->select(['id', 'name', 'slug', 'country_id'])
            ->orderBy('name')
            ->get()
            ->map(fn ($ws) => [
                'id' => $ws->id,
                'name' => $ws->name,
                'code' => $ws->slug, // Map slug to 'code' as expected by frontend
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

    /**
     * Send password reset link to user.
     */
    public function sendPasswordReset(User $user): RedirectResponse
    {
        // Use Laravel's Password broker
        $status = \Illuminate\Support\Facades\Password::broker()->sendResetLink(
            ['email' => $user->email]
        );

        return $status === \Illuminate\Support\Facades\Password::RESET_LINK_SENT
            ? back()->with('success', __($status))
            : back()->withErrors(['email' => __($status)]);
    }
}
