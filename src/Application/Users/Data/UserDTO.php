<?php

declare(strict_types=1);

namespace Src\Application\Users\Data;

use Src\Domain\Users\Entities\User;

/**
 * Data transfer object representing a user for API/view consumption.
 */
final readonly class UserDTO
{
    /**
     * @param  array<string>  $roles
     * @param  array<int>  $workspaceIds
     */
    public function __construct(
        public int $id,
        public string $name,
        public string $lastName,
        public string $fullName,
        public string $email,
        public string $status,
        public string $lang,
        public array $roles,
        public ?string $position,
        public ?int $departmentId,
        public ?string $departmentName,
        public ?int $activeWorkspaceId,
        public array $workspaceIds,
        public ?string $avatarUrl,
        public ?string $lastLoginAt,
        public int $loginCount,
        public bool $receiveNotifications,

        public array $territories,
        public ?string $createdAt,
    ) {}

    /**
     * Create from domain entity.
     *
     * @param  array<int>  $workspaceIds
     */
    public static function fromEntity(
        User $user,
        array $workspaceIds = [],
        ?string $departmentName = null,
        ?string $avatarUrl = null,
    ): self {
        // Ensure roles relationship is loaded
        if (! $user->relationLoaded('roles')) {
            $user->load('roles');
        }

        // Ensure territories relationship is loaded for DTO
        if (! $user->relationLoaded('territories')) {
            $user->load('territories');
        }

        // Get role names from relationship
        $roleNames = $user->roles->pluck('name')->toArray();

        // Map territories
        $territories = $user->territories->map(fn ($t) => [
            'id' => $t->id,
            'name' => $t->name,
            'country_id' => $t->country_id,
        ])->toArray();

        return new self(
            id: $user->id,
            name: $user->name,
            lastName: $user->last_name ?? '',
            fullName: $user->full_name,
            email: $user->email,
            status: $user->status->value,
            lang: $user->lang,
            roles: $roleNames,
            position: $user->position,
            departmentId: $user->department_id,
            departmentName: $departmentName,
            activeWorkspaceId: $user->getActiveWorkspaceId(),
            workspaceIds: $workspaceIds,
            avatarUrl: $avatarUrl ?? $user->avatar_url,
            lastLoginAt: $user->last_login_at?->format('Y-m-d H:i:s'),
            loginCount: $user->login_count,
            receiveNotifications: $user->receive_notifications ?? false,
            territories: $territories,
            createdAt: $user->created_at?->format('Y-m-d H:i:s'),
        );
    }
}
