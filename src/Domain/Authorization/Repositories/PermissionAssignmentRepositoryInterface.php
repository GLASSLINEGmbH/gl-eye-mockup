<?php

declare(strict_types=1);

namespace Src\Domain\Authorization\Repositories;

use Src\Domain\Authorization\Entities\PermissionAssignment;
use Src\Domain\Authorization\Enums\AssignmentType;
use Src\Domain\Authorization\ValueObjects\PermissionId;

interface PermissionAssignmentRepositoryInterface
{
    /**
     * Find assignments for a specific assignable entity.
     *
     * @return array<PermissionAssignment>
     */
    public function findByAssignable(AssignmentType $type, int $assignableId): array;

    /**
     * Find a specific assignment.
     */
    public function findOne(
        PermissionId $permissionId,
        AssignmentType $type,
        int $assignableId
    ): ?PermissionAssignment;

    /**
     * Assign permission (grant or deny).
     */
    public function assign(
        PermissionId $permissionId,
        AssignmentType $type,
        int $assignableId,
        bool $granted
    ): void;

    /**
     * Remove an assignment.
     */
    public function remove(
        PermissionId $permissionId,
        AssignmentType $type,
        int $assignableId
    ): void;

    /**
     * Remove all assignments for an assignable entity.
     */
    public function removeAllForAssignable(AssignmentType $type, int $assignableId): void;
}
