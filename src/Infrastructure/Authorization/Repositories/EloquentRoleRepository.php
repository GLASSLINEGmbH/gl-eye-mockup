<?php

declare(strict_types=1);

namespace Src\Infrastructure\Authorization\Repositories;

use Src\Domain\Authorization\Entities\Role;
use Src\Domain\Authorization\Repositories\RoleRepositoryInterface;
use Src\Domain\Authorization\ValueObjects\RoleId;

final class EloquentRoleRepository implements RoleRepositoryInterface
{
    public function findById(RoleId $id): ?Role
    {
        return Role::find($id->value());
    }

    public function findByName(string $name): ?Role
    {
        return Role::where('name', $name)->first();
    }

    public function findAll(): array
    {
        return Role::all()->all();
    }

    public function findByUserId(int $userId): array
    {
        return Role::whereHas('users', function ($query) use ($userId) {
            $query->where('users.id', $userId);
        })->get()->all();
    }

    public function save(Role $role): RoleId
    {
        $role->save();

        return new RoleId($role->id);
    }

    public function delete(Role $role): void
    {
        if ($role->isSystem()) {
            throw new \DomainException('Cannot delete a system role.');
        }

        $role->delete();
    }

    public function assignToUser(RoleId $roleId, int $userId): void
    {
        $role = $this->findById($roleId);

        if (! $role) {
            throw new \InvalidArgumentException('Role not found.');
        }

        $role->users()->syncWithoutDetaching([$userId]);
    }

    public function removeFromUser(RoleId $roleId, int $userId): void
    {
        $role = $this->findById($roleId);

        if (! $role) {
            throw new \InvalidArgumentException('Role not found.');
        }

        $role->users()->detach($userId);
    }
}
