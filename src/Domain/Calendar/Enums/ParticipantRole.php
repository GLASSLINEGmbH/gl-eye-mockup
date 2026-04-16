<?php

declare(strict_types=1);

namespace Src\Domain\Calendar\Enums;

enum ParticipantRole: string
{
    case Organizer = 'organizer';
    case Lead = 'lead';
    case Customer = 'customer';
    case Other = 'other';

    public function label(): string
    {
        return match ($this) {
            self::Organizer => 'Organizer',
            self::Lead => 'Lead',
            self::Customer => 'Customer',
            self::Other => 'Other',
        };
    }
}
