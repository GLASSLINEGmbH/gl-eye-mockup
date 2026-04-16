<?php

declare(strict_types=1);

namespace Src\Domain\Calendar\Enums;

enum EventType: string
{
    case Visit = 'visit';
    case Meeting = 'meeting';
    case Call = 'call';
    case Other = 'other';

    public function label(): string
    {
        return match ($this) {
            self::Visit => 'Visit',
            self::Meeting => 'Meeting',
            self::Call => 'Call',
            self::Other => 'Other',
        };
    }

    /**
     * Default color for event type (hex).
     */
    public function color(): string
    {
        return match ($this) {
            self::Visit => '#10B981',    // Green
            self::Meeting => '#3B82F6',  // Blue
            self::Call => '#8B5CF6',     // Purple
            self::Other => '#6B7280',    // Gray
        };
    }
}
