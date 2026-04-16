<?php

declare(strict_types=1);

namespace Src\Domain\Authorization\Repositories;

use Src\Domain\Authorization\Entities\Role;
use Src\Domain\Authorization\ValueObjects\RoleId;

interface RoleRepositoryInterface
{
    public function findById(RoleId $id): ?Role;

    public function findByName(string $name): ?Role;

    /**
     * @return array<Role>
     */
    public function findAll(): array;

    /**
     * @return array<Role>
     */
    public function findByUserId(int $userId): array;

    public function save(Role $role): RoleId;

    public function delete(Role $role): void;

    /**
     * Assign a role to a user.
     */
    public function assignToUser(RoleId $roleId, int $userId): void;

    /**
     * Remove a role from a user.
     */
    public function removeFromUser(RoleId $roleId, int $userId): void;
}
