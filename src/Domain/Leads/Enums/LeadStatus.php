<?php

namespace Src\Domain\Leads\Enums;

enum LeadStatus: string
{
    case NEW = 'new';
    case IN_PROGRESS = 'in_progress';
    case INTERESTED = 'interested';
    case CONVERTED = 'converted';
    case NO_INTEREST = 'no_interest';

    public function label(): string
    {
        return match ($this) {
            self::NEW => 'Neu',
            self::IN_PROGRESS => 'In Bearbeitung',
            self::INTERESTED => 'Interesse',
            self::CONVERTED => 'Konvertiert',
            self::NO_INTEREST => 'Kein Interesse',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::NEW => 'blue',
            self::IN_PROGRESS => 'yellow',
            self::INTERESTED => 'orange',
            self::CONVERTED => 'green',
            self::NO_INTEREST => 'gray',
        };
    }
}
