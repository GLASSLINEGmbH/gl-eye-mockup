<?php

declare(strict_types=1);

namespace Src\Domain\Offer\Enums;

enum OfferStatus: string
{
    case Draft = 'draft';
    case Sent = 'sent';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draft',
            self::Sent => 'Sent',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Draft => 'gray',
            self::Sent => 'blue',
        };
    }

    public function isEditable(): bool
    {
        return match ($this) {
            self::Draft => true,
            default => false,
        };
    }
}
