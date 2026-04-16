<?php

declare(strict_types=1);

namespace Src\Domain\Calendar\Enums;

enum EventStatus: string
{
    case Pending = 'pending';
    case Confirmed = 'confirmed';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Pending',
            self::Confirmed => 'Confirmed',
            self::Cancelled => 'Cancelled',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Pending => '#F59E0B',    // Amber
            self::Confirmed => '#10B981',  // Green
            self::Cancelled => '#EF4444',  // Red
        };
    }
}
