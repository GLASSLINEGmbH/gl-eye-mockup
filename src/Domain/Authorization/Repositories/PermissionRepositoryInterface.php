<?php

declare(strict_types=1);

namespace Src\Domain\Authorization\Repositories;

use Src\Domain\Authorization\Entities\Permission;
use Src\Domain\Authorization\ValueObjects\PermissionId;

interface PermissionRepositoryInterface
{
    public function findById(PermissionId $id): ?Permission;

    public function findByKey(string $resource, string $action): ?Permission;

    /**
     * @return array<Permission>
     */
    public function findAll(): array;

    /**
     * @return array<Permission>
     */
    public function findByResource(string $resource): array;

    public function save(Permission $permission): PermissionId;

    public function delete(Permission $permission): void;

    /**
     * Sync permissions from discovered policies.
     *
     * @param  array<array{resource: string, action: string}>  $permissions
     */
    public function syncFromPolicies(array $permissions): void;
}
