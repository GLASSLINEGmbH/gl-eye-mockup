<?php

namespace Src\Domain\Leads\Enums;

enum LeadPriority: string
{
    case LOW = 'low';
    case MEDIUM = 'medium';
    case HIGH = 'high';
    case VERY_HIGH = 'very_high';

    public function label(): string
    {
        return match ($this) {
            self::LOW => 'Niedrig',
            self::MEDIUM => 'Mittel',
            self::HIGH => 'Hoch',
            self::VERY_HIGH => 'Sehr Hoch',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::LOW => 'gray',
            self::MEDIUM => 'blue',
            self::HIGH => 'orange',
            self::VERY_HIGH => 'red',
        };
    }
}
