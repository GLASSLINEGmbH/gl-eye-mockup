<?php

declare(strict_types=1);

namespace Src\Infrastructure\Users\Persistence\Repositories;

use Src\Domain\Shared\ValueObjects\DepartmentId;
use Src\Domain\Shared\ValueObjects\WorkspaceId;
use Src\Domain\Users\Entities\User;
use Src\Domain\Users\Repositories\UserRepositoryInterface;
use Src\Domain\Users\ValueObjects\UserEmail;
use Src\Domain\Users\ValueObjects\UserId;

/**
 * Eloquent implementation of the UserRepositoryInterface.
 *
 * Handles persistence of User domain entities using Eloquent models.
 */
final class EloquentUserRepository implements UserRepositoryInterface
{
    // ─────────────────────────────────────────────────────────────────────────────
    // QUERIES
    // ─────────────────────────────────────────────────────────────────────────────

    public function findById(UserId $id): ?User
    {
        return User::query()->with(['roles'])->find($id->value());
    }

    public function findByEmail(UserEmail $email): ?User
    {
        return User::query()
            ->with(['roles'])
            ->where('email', $email->value())
            ->first();
    }

    public function emailExists(UserEmail $email, ?UserId $excludingUserId = null): bool
    {
        $query = User::query()->where('email', $email->value());

        if ($excludingUserId !== null) {
            $query->where('id', '!=', $excludingUserId->value());
        }

        return $query->exists();
    }

    public function findPaginated(
        int $page = 1,
        int $perPage = 25,
        array $filters = [],
        ?string $sortBy = null,
        string $sortDirection = 'asc',
    ): array {
        $query = User::query()->with(['roles']);

        // Apply filters
        $this->applyFilters($query, $filters);

        // Apply sorting
        $sortBy = $sortBy ?? 'name';
        $sortDirection = strtolower($sortDirection) === 'desc' ? 'desc' : 'asc';

        match ($sortBy) {
            'email' => $query->orderBy('email', $sortDirection),
            'status' => $query->orderBy('status', $sortDirection),
            'created_at' => $query->orderBy('created_at', $sortDirection),
            'last_login_at' => $query->orderBy('last_login_at', $sortDirection),
            default => $query->orderBy('name', $sortDirection)->orderBy('last_name', $sortDirection),
        };

        // Paginate
        $paginated = $query->paginate(perPage: $perPage, page: $page);

        return [
            'data' => $paginated->items(),
            'total' => $paginated->total(),
            'perPage' => $paginated->perPage(),
            'currentPage' => $paginated->currentPage(),
            'lastPage' => $paginated->lastPage(),
        ];
    }

    public function search(string $query, int $limit = 50): array
    {
        return User::query()
            ->where(function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                    ->orWhere('last_name', 'like', "%{$query}%")
                    ->orWhere('email', 'like', "%{$query}%");
            })
            ->orderBy('name')
            ->limit($limit)
            ->get()
            ->all();
    }

    public function count(?string $status = null): int
    {
        $query = User::query();

        if ($status !== null) {
            $query->where('status', $status);
        }

        return $query->count();
    }

    // ─────────────────────────────────────────────────────────────────────────────
    // PERSISTENCE
    // ─────────────────────────────────────────────────────────────────────────────

    public function save(User $user): void
    {
        $user->save();
    }

    public function delete(UserId $id): void
    {
        User::query()->where('id', $id->value())->delete();
    }

    public function nextIdentity(): UserId
    {
        // Get next available ID
        $maxId = User::query()->max('id') ?? 0;

        return new UserId($maxId + 1);
    }

    // ─────────────────────────────────────────────────────────────────────────────
    // WORKSPACE ASSIGNMENTS
    // ─────────────────────────────────────────────────────────────────────────────

    public function getAssignedWorkspaces(UserId $userId): array
    {
        $user = User::query()->find($userId->value());

        if ($user === null) {
            return [];
        }

        return $user->workspaces
            ->map(fn ($workspace) => new WorkspaceId($workspace->id))
            ->all();
    }

    public function syncWorkspaces(UserId $userId, array $workspaceIds): void
    {
        $user = User::query()->find($userId->value());

        if ($user === null) {
            return;
        }

        $ids = array_map(fn (WorkspaceId $id) => $id->value(), $workspaceIds);
        $user->workspaces()->sync($ids);
    }

    public function setActiveWorkspace(UserId $userId, ?WorkspaceId $workspaceId): void
    {
        $user = User::query()->find($userId->value());

        if ($user === null) {
            return;
        }

        $user->setActiveWorkspaceId($workspaceId?->value());
    }

    // ─────────────────────────────────────────────────────────────────────────────
    // SALES REGIONS
    // ─────────────────────────────────────────────────────────────────────────────

    public function getSalesRegions(UserId $userId): array
    {
        $user = User::query()->find($userId->value());

        if ($user === null) {
            return [];
        }

        // Note: Regions table doesn't exist yet, return empty for now
        // return $user->regions->pluck('id')->all();
        return [];
    }

    public function syncSalesRegions(UserId $userId, array $regionIds): void
    {
        $user = User::query()->find($userId->value());

        if ($user === null) {
            return;
        }

        // Note: Regions table doesn't exist yet
        // $user->regions()->sync($regionIds);
    }

    public function syncSalesCountries(UserId $userId, array $countryIds): void
    {
        $user = User::query()->find($userId->value());

        if ($user === null) {
            return;
        }

        // Note: Countries relationship doesn't exist yet
        // $user->countries()->sync($countryIds);
    }

    // ─────────────────────────────────────────────────────────────────────────────
    // DEPARTMENT ASSIGNMENT
    // ─────────────────────────────────────────────────────────────────────────────

    public function setDepartment(UserId $userId, ?DepartmentId $departmentId): void
    {
        User::query()
            ->where('id', $userId->value())
            ->update(['department_id' => $departmentId?->value()]);
    }

    // ─────────────────────────────────────────────────────────────────────────────
    // LOOKUPS
    // ─────────────────────────────────────────────────────────────────────────────

    public function getAvailableRoles(): array
    {
        return \Src\Domain\Authorization\Entities\Role::query()
            ->orderBy('name')
            ->pluck('name')
            ->all();
    }

    public function getAvailablePositions(): array
    {
        return User::query()
            ->whereNotNull('position')
            ->where('position', '!=', '')
            ->distinct()
            ->orderBy('position')
            ->pluck('position')
            ->all();
    }

    public function getUserDetailsByIds(array $userIds): array
    {
        if (empty($userIds)) {
            return [];
        }

        // Extract integer IDs from UserId value objects
        $ids = array_map(fn (UserId $userId) => $userId->value(), $userIds);

        // Fetch users
        $users = User::query()
            ->whereIn('id', $ids)
            ->get(['id', 'name', 'last_name', 'avatar']);

        $result = [];
        foreach ($users as $user) {
            $fullName = trim("{$user->name} {$user->last_name}");
            $avatarUrl = $user->avatar
                ? (str_starts_with($user->avatar, 'http')
                    ? $user->avatar
                    : \Illuminate\Support\Facades\Storage::disk('public')->url($user->avatar))
                : null;

            $result[$user->id] = [
                'id' => $user->id,
                'name' => $fullName,
                'avatar' => $avatarUrl,
            ];
        }

        return $result;
    }

    public function getSellers(): array
    {
        $salesRoles = [
            'Sales Representative',
            'External Sales Representative',
            'Sales Team Leader'
        ];

        return User::query()
            ->whereHas('roles', fn ($q) => $q->whereIn('name', $salesRoles))
            ->orderBy('name')
            ->get(['id', 'name', 'last_name'])
            ->map(fn ($user) => [
                'id' => $user->id,
                'name' => trim("{$user->name} {$user->last_name}")
            ])
            ->all();
    }

    // ─────────────────────────────────────────────────────────────────────────────
    // PRIVATE HELPERS
    // ─────────────────────────────────────────────────────────────────────────────

    private function applyFilters(\Illuminate\Database\Eloquent\Builder $query, array $filters): void
    {
        if (isset($filters['search']) && $filters['search'] !== '') {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('position', 'like', "%{$search}%");
            });
        }

        if (isset($filters['status']) && $filters['status'] !== '') {
            $query->where('status', $filters['status']);
        }

        if (isset($filters['role']) && $filters['role'] !== '') {
            $query->whereHas('roles', fn ($q) => $q->where('name', $filters['role']));
        }

        if (isset($filters['department_id'])) {
            $query->where('department_id', $filters['department_id']);
        }
    }
}
