<?php

declare(strict_types=1);

namespace Src\Domain\Calendar\Enums;

enum EventSource: string
{
    case Manual = 'manual';
    case VisitAuto = 'visit_auto';

    public function label(): string
    {
        return match ($this) {
            self::Manual => 'Manual',
            self::VisitAuto => 'Visit (Auto)',
        };
    }

    public function isFromVisit(): bool
    {
        return $this === self::VisitAuto;
    }
}
