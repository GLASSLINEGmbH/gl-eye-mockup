<?php

declare(strict_types=1);

namespace Src\Domain\Maps\Enums;

enum MarkerColor: string
{
    case Red = 'red';      // No orders/revenue
    case Green = 'green';  // 2025 revenue
    case Blue = 'blue';    // 2023-2024 revenue
    case Yellow = 'yellow'; // Leads/Interessenten
    case Orange = 'orange'; // 2019-2022 revenue

    public function label(): string
    {
        return match ($this) {
            self::Red => 'Nur Anfrage (0 Aufträge/Angebote)',
            self::Green => 'Aktuelles Geschäftsjahr (Umsatz)',
            self::Blue => 'Letzte 2 Geschäftsjahre (Umsatz, wenn aktuell = 0)',
            self::Yellow => 'Nur Interessente über Salesviewer',
            self::Orange => 'Historischer Umsatz (3-6 Jahre)',
        };
    }

    public function hex(): string
    {
        return match ($this) {
            self::Red => '#ef4444',
            self::Green => '#22c55e',
            self::Blue => '#3b82f6',
            self::Yellow => '#eab308',
            self::Orange => '#f97316',
        };
    }
}
