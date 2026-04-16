<?php

declare(strict_types=1);

namespace Src\Infrastructure\Authorization\Services;

use Illuminate\Support\Facades\DB;
use Src\Domain\Authorization\Contracts\PermissionResolverInterface;

/**
 * Resolves permissions from database with hierarchy:
 * 1. User permissions (highest priority)
 * 2. Department permissions
 * 3. Role permissions (lowest priority)
 */
final class DatabasePermissionResolver implements PermissionResolverInterface
{
    public function resolve(int $userId, string $resource, string $action): bool
    {
        // 1. Check individual user permissions (highest priority)
        $userPermission = $this->getUserPermission($userId, $resource, $action);
        if ($userPermission !== null) {
            return $userPermission;
        }

        // 2. Check department permissions
        $departmentPermission = $this->getDepartmentPermission($userId, $resource, $action);
        if ($departmentPermission !== null) {
            return $departmentPermission;
        }

        // 3. Check role permissions (lowest priority)
        return $this->getRolePermission($userId, $resource, $action) ?? false;
    }

    public function getAllPermissionsForUser(int $userId): array
    {
        $permissions = [];

        // Fetch all defined permissions
        $allDefinitions = DB::table('permissions')->get();

        foreach ($allDefinitions as $def) {
            $key = "{$def->resource}.{$def->action}";
            $permissions[$key] = $this->resolve($userId, (string) $def->resource, (string) $def->action);
        }

        return $permissions;
    }

    private function getUserPermission(int $userId, string $resource, string $action): ?bool
    {
        $assignment = DB::table('permission_assignments as pa')
            ->join('permissions as p', 'pa.permission_id', '=', 'p.id')
            ->where('pa.assignable_type', 'user')
            ->where('pa.assignable_id', $userId)
            ->where(function ($query) use ($resource, $action) {
                $query->where(function ($q) use ($resource, $action) {
                    $q->where('p.resource', $resource)->where('p.action', $action);
                })
                    ->orWhere(function ($q) use ($resource) {
                        $q->where('p.resource', $resource)->where('p.action', '*');
                    })
                    ->orWhere(function ($q) use ($action) {
                        $q->where('p.resource', '*')->where('p.action', $action);
                    })
                    ->orWhere(function ($q) {
                        $q->where('p.resource', '*')->where('p.action', '*');
                    });
            })
            ->orderByRaw("CASE 
                WHEN p.resource = ? AND p.action = ? THEN 1
                WHEN p.resource = ? AND p.action = '*' THEN 2
                WHEN p.resource = '*' AND p.action = ? THEN 3
                WHEN p.resource = '*' AND p.action = '*' THEN 4
                ELSE 5 END", [$resource, $action, $resource, $action])
            ->first();

        return $assignment ? (bool) $assignment->granted : null;
    }

    private function getDepartmentPermission(int $userId, string $resource, string $action): ?bool
    {
        // Get user's department
        $departmentId = DB::table('users')
            ->where('id', $userId)
            ->value('department_id');

        if (! $departmentId) {
            return null;
        }

        $assignment = DB::table('permission_assignments as pa')
            ->join('permissions as p', 'pa.permission_id', '=', 'p.id')
            ->where('pa.assignable_type', 'department')
            ->where('pa.assignable_id', $departmentId)
            ->where(function ($query) use ($resource, $action) {
                $query->where(function ($q) use ($resource, $action) {
                    $q->where('p.resource', $resource)->where('p.action', $action);
                })
                    ->orWhere(function ($q) use ($resource) {
                        $q->where('p.resource', $resource)->where('p.action', '*');
                    })
                    ->orWhere(function ($q) use ($action) {
                        $q->where('p.resource', '*')->where('p.action', $action);
                    })
                    ->orWhere(function ($q) {
                        $q->where('p.resource', '*')->where('p.action', '*');
                    });
            })
            ->orderByRaw("CASE 
                WHEN p.resource = ? AND p.action = ? THEN 1
                WHEN p.resource = ? AND p.action = '*' THEN 2
                WHEN p.resource = '*' AND p.action = ? THEN 3
                WHEN p.resource = '*' AND p.action = '*' THEN 4
                ELSE 5 END", [$resource, $action, $resource, $action])
            ->first();

        return $assignment ? (bool) $assignment->granted : null;
    }

    private function getRolePermission(int $userId, string $resource, string $action): ?bool
    {
        // Check if any of the user's roles have this permission
        $assignment = DB::table('permission_assignments as pa')
            ->join('permissions as p', 'pa.permission_id', '=', 'p.id')
            ->join('user_roles as ur', function ($join) use ($userId) {
                $join->on('pa.assignable_id', '=', 'ur.role_id')
                    ->where('ur.user_id', $userId);
            })
            ->where('pa.assignable_type', 'role')
            ->where(function ($query) use ($resource, $action) {
                $query->where(function ($q) use ($resource, $action) {
                    $q->where('p.resource', $resource)->where('p.action', $action);
                })
                    ->orWhere(function ($q) use ($resource) {
                        $q->where('p.resource', $resource)->where('p.action', '*');
                    })
                    ->orWhere(function ($q) use ($action) {
                        $q->where('p.resource', '*')->where('p.action', $action);
                    })
                    ->orWhere(function ($q) {
                        $q->where('p.resource', '*')->where('p.action', '*');
                    });
            })
            ->orderByDesc('pa.granted') // Prefer grants over denials for roles
            ->orderByRaw("CASE 
                WHEN p.resource = ? AND p.action = ? THEN 1
                WHEN p.resource = ? AND p.action = '*' THEN 2
                WHEN p.resource = '*' AND p.action = ? THEN 3
                WHEN p.resource = '*' AND p.action = '*' THEN 4
                ELSE 5 END", [$resource, $action, $resource, $action])
            ->first();

        return $assignment ? (bool) $assignment->granted : null;
    }
}
