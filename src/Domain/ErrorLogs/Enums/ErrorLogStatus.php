<?php

declare(strict_types=1);

namespace Src\Domain\ErrorLogs\Enums;

enum ErrorLogStatus: string
{
    case New = 'new';
    case Acknowledged = 'acknowledged';
    case InProgress = 'in_progress';
    case Resolved = 'resolved';
    case Ignored = 'ignored';

    /**
     * Get color for UI display.
     */
    public function color(): string
    {
        return match ($this) {
            self::New => 'red',
            self::Acknowledged => 'yellow',
            self::InProgress => 'blue',
            self::Resolved => 'green',
            self::Ignored => 'gray',
        };
    }

    /**
     * Get badge variant for UI display.
     */
    public function badgeVariant(): string
    {
        return match ($this) {
            self::New => 'destructive',
            self::Acknowledged => 'warning',
            self::InProgress => 'default',
            self::Resolved => 'success',
            self::Ignored => 'secondary',
        };
    }

    /**
     * Get human-readable label.
     */
    public function label(): string
    {
        return match ($this) {
            self::New => 'New',
            self::Acknowledged => 'Acknowledged',
            self::InProgress => 'In Progress',
            self::Resolved => 'Resolved',
            self::Ignored => 'Ignored',
        };
    }

    /**
     * Check if this status is considered "open" (needs attention).
     */
    public function isOpen(): bool
    {
        return in_array($this, [self::New, self::Acknowledged, self::InProgress], true);
    }

    /**
     * Check if this status is considered "closed".
     */
    public function isClosed(): bool
    {
        return in_array($this, [self::Resolved, self::Ignored], true);
    }
}
