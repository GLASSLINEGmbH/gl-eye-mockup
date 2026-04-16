<?php

declare(strict_types=1);

namespace Src\Application\Users\Data;

/**
 * Data transfer object for creating a new user.
 */
final readonly class CreateUserData
{
    /**
     * @param  array<string>  $roles
     * @param  array<int>  $workspaceIds
     */
    public function __construct(
        public string $name,
        public string $lastName,
        public string $email,
        public string $password,
        public array $roles,
        public array $workspaceIds,
        public ?int $departmentId = null,
        public ?string $position = null,
        public string $locale = 'de',
        public bool $receiveNotifications = true,
        public bool $accessToLeads = false,
        public ?\Src\Domain\Users\Enums\UserStatus $status = null,
    ) {}
}
