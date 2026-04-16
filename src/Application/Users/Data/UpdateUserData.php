<?php

declare(strict_types=1);

namespace Src\Application\Users\Data;

/**
 * Data transfer object for updating an existing user.
 */
final readonly class UpdateUserData
{
    /**
     * @param  array<string>|null  $roles
     * @param  array<int>|null  $workspaceIds
     */
    public function __construct(
        public int $userId,
        public ?string $name = null,
        public ?string $lastName = null,
        public ?string $email = null,
        public ?array $roles = null,
        public ?array $workspaceIds = null,
        public ?int $departmentId = null,
        public ?string $position = null,
        public ?string $locale = null,
        public ?bool $receiveNotifications = null,
        public ?bool $accessToLeads = null,
        public ?array $territories = null,
    ) {}

    public function hasNameChanges(): bool
    {
        return $this->name !== null || $this->lastName !== null;
    }

    public function hasRoleChanges(): bool
    {
        return $this->roles !== null;
    }

    public function hasWorkspaceChanges(): bool
    {
        return $this->workspaceIds !== null;
    }
}
