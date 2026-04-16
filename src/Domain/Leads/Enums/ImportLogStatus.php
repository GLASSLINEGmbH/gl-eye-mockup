<?php

declare(strict_types=1);

namespace Src\Domain\Leads\Enums;

enum ImportLogStatus: string
{
    case RUNNING = 'running';
    case QUEUED = 'queued';
    case COMPLETED = 'completed';
    case FAILED = 'failed';

    public function label(): string
    {
        return match ($this) {
            self::RUNNING => 'Läuft',
            self::QUEUED => 'In Warteschlange',
            self::COMPLETED => 'Abgeschlossen',
            self::FAILED => 'Fehlgeschlagen',
        };
    }
}
