<?php

namespace Src\Presentation\AuthorizationManagement\Controllers;

use Inertia\Inertia;
use Src\Domain\Authorization\Entities\Role;
use Src\Domain\Authorization\Services\PermissionService;
use Src\Domain\Authorization\Services\RoleService;
use Src\Presentation\AuthorizationManagement\Requests\StoreRoleRequest;
use Src\Presentation\AuthorizationManagement\Requests\UpdateRoleRequest;

class RoleController
{
    public function __construct(
        protected RoleService $roleService,
        protected PermissionService $permissionService
    ) {}

    public function index()
    {
        $roles = Role::withCount('users')
            ->with('permissionAssignments.permission')
            ->get()
            ->map(function ($role) {
                // Convert role to array
                $roleArray = $role->toArray();

                // Map permissions to a simple list of keys for the frontend
                $roleArray['permissions'] = $role->permissionAssignments
                    ->map(fn ($a) => $a->permission->resource.'.'.$a->permission->action)
                    ->values()
                    ->toArray();

                return $roleArray;
            });

        return Inertia::render('Authorization/RoleManager', [
            'roles' => $roles,
            'permissions' => $this->permissionService->getGroupedPermissions(),
        ]);
    }

    public function store(StoreRoleRequest $request)
    {
        $role = $this->roleService->createRole(
            $request->input('name'),
            $request->input('description')
        );

        if ($request->has('permissions')) {
            $this->roleService->syncPermissions($role, $request->input('permissions'));
        }

        return redirect()->back()->with('success', __('roles.messages.created'));
    }

    public function update(UpdateRoleRequest $request, Role $role)
    {
        $this->roleService->updateRole($role, $request->only(['name', 'description']));

        if ($request->has('permissions')) {
            $this->roleService->syncPermissions($role, $request->input('permissions'));
        }

        return redirect()->back()->with('success', __('roles.messages.updated'));
    }

    public function destroy(Role $role)
    {
        try {
            $this->roleService->deleteRole($role);

            return redirect()->back()->with('success', __('roles.messages.deleted'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
