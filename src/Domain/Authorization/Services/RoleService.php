<?php

declare(strict_types=1);

namespace Src\Domain\Authorization\Services;

use Illuminate\Support\Facades\DB;
use Src\Domain\Authorization\Entities\Permission;
use Src\Domain\Authorization\Entities\Role;

// Assuming this exists or using Eloquent directly for now as per pragmatic approach

class RoleService
{
    public function __construct(
        protected PermissionService $permissionService
    ) {}

    public function createRole(string $name, ?string $description = null, bool $isSystem = false): Role
    {
        return Role::create([
            'name' => $name,
            'description' => $description,
            'is_system' => $isSystem,
        ]);
    }

    public function updateRole(Role $role, array $data): Role
    {
        if ($role->isSystem() && isset($data['name']) && $data['name'] !== $role->name) {
            // System roles might be prevented from rename in model, but good to check here or rely on exception
            // The model throws DomainException, so we can let it bubble or catch/rethrow.
        }

        $role->update($data);

        return $role;
    }

    public function syncPermissions(Role $role, array $permissionKeys): void
    {
        // 1. Resolve keys to IDs
        // Keys are "resource.action"

        $permissionIds = [];

        if (in_array('*', $permissionKeys)) {
            // Assign the global wildcard permission
            $this->assignKeysToRole($role, ['*.*']);

            return;
        }

        $this->assignKeysToRole($role, $permissionKeys);
    }

    protected function assignKeysToRole(Role $role, array $keys): void
    {
        $permissions = [];
        foreach ($keys as $key) {
            // Handle global wildcard explicitly
            if ($key === '*' || $key === '*.*') {
                $permissions[] = '*.*';

                continue;
            }

            // Handle wildcards like "users.*"
            if (str_ends_with($key, '.*')) {
                $resource = substr($key, 0, -2);
                // Find all perms for this resource
                $group = config("permissions.permissions.{$resource}");
                if ($group) {
                    foreach (array_keys($group) as $action) {
                        $permissions[] = "{$resource}.{$action}";
                    }
                }
            } else {
                $permissions[] = $key;
            }
        }

        $permissions = array_unique($permissions);

        // Fetch IDs
        $ids = [];
        foreach ($permissions as $pKey) {
            [$resource, $action] = explode('.', $pKey, 2);
            $perm = Permission::where('resource', $resource)
                ->where('action', $action)
                ->first();

            if ($perm) {
                $ids[] = $perm->id;
            } else {
                // Optionally create if missing? Better to rely on sync.
                // For now, ignore invalid keys.
            }
        }

        // Sync using intermediary table
        // We need to use permissionAssignments relationship or a simpler user_roles/permissions pivot?
        // PermissionAssignment is polymorphic.

        // Clear existing for this role
        $role->permissionAssignments()->delete();

        // Create new
        $assignments = [];
        foreach ($ids as $id) {
            $assignments[] = [
                'permission_id' => $id,
                'assignable_type' => 'role', // verify map in MorphMap if used, or raw string
                'assignable_id' => $role->id,
                'granted' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        if (! empty($assignments)) {
            DB::table('permission_assignments')->insert($assignments);
        }
    }

    public function deleteRole(Role $role): void
    {
        if ($role->isSystem()) {
            throw new \DomainException('Cannot delete system role.');
        }

        $role->delete();
    }
}
