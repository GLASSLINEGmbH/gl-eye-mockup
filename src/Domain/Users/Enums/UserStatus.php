<?php

declare(strict_types=1);

namespace Src\Domain\Users\Enums;

/**
 * User status enum.
 */
enum UserStatus: string
{
    case Active = 'active';
    case Inactive = 'inactive';
    case Blocked = 'blocked';
    case Pending = 'pending';

    public function isActive(): bool
    {
        return $this === self::Active;
    }

    public function canLogin(): bool
    {
        return $this === self::Active;
    }

    public function label(): string
    {
        return match ($this) {
            self::Active => 'Active',
            self::Inactive => 'Inactive',
            self::Blocked => 'Blocked',
            self::Pending => 'Pending Activation',
        };
    }
}
