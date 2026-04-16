<?php

declare(strict_types=1);

namespace Src\Infrastructure\Authorization\Repositories;

use Src\Domain\Authorization\Entities\PermissionAssignment;
use Src\Domain\Authorization\Enums\AssignmentType;
use Src\Domain\Authorization\Repositories\PermissionAssignmentRepositoryInterface;
use Src\Domain\Authorization\ValueObjects\PermissionId;

final class EloquentPermissionAssignmentRepository implements PermissionAssignmentRepositoryInterface
{
    public function findByAssignable(AssignmentType $type, int $assignableId): array
    {
        return PermissionAssignment::where('assignable_type', $type->value)
            ->where('assignable_id', $assignableId)
            ->get()
            ->all();
    }

    public function findOne(
        PermissionId $permissionId,
        AssignmentType $type,
        int $assignableId
    ): ?PermissionAssignment {
        return PermissionAssignment::where('permission_id', $permissionId->value())
            ->where('assignable_type', $type->value)
            ->where('assignable_id', $assignableId)
            ->first();
    }

    public function assign(
        PermissionId $permissionId,
        AssignmentType $type,
        int $assignableId,
        bool $granted
    ): void {
        PermissionAssignment::updateOrCreate([
            'permission_id' => $permissionId->value(),
            'assignable_type' => $type->value,
            'assignable_id' => $assignableId,
        ], [
            'granted' => $granted,
        ]);
    }

    public function remove(
        PermissionId $permissionId,
        AssignmentType $type,
        int $assignableId
    ): void {
        PermissionAssignment::where('permission_id', $permissionId->value())
            ->where('assignable_type', $type->value)
            ->where('assignable_id', $assignableId)
            ->delete();
    }

    public function removeAllForAssignable(AssignmentType $type, int $assignableId): void
    {
        PermissionAssignment::where('assignable_type', $type->value)
            ->where('assignable_id', $assignableId)
            ->delete();
    }
}
