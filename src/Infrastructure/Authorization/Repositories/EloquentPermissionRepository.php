<?php

declare(strict_types=1);

namespace Src\Infrastructure\Authorization\Repositories;

use Src\Domain\Authorization\Entities\Permission;
use Src\Domain\Authorization\Repositories\PermissionRepositoryInterface;
use Src\Domain\Authorization\ValueObjects\PermissionId;

final class EloquentPermissionRepository implements PermissionRepositoryInterface
{
    public function findById(PermissionId $id): ?Permission
    {
        return Permission::find($id->value());
    }

    public function findByKey(string $resource, string $action): ?Permission
    {
        return Permission::where('resource', $resource)
            ->where('action', $action)
            ->first();
    }

    public function findAll(): array
    {
        return Permission::all()->all();
    }

    public function findByResource(string $resource): array
    {
        return Permission::where('resource', $resource)->get()->all();
    }

    public function save(Permission $permission): PermissionId
    {
        $permission->save();

        return new PermissionId($permission->id);
    }

    public function delete(Permission $permission): void
    {
        $permission->delete();
    }

    public function syncFromPolicies(array $permissions): void
    {
        foreach ($permissions as $permissionData) {
            Permission::firstOrCreate([
                'resource' => $permissionData['resource'],
                'action' => $permissionData['action'],
            ], [
                'description' => $permissionData['description'] ?? null,
            ]);
        }
    }
}
