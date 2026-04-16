<?php

declare(strict_types=1);

namespace Src\Domain\Offer\Enums;

enum OfferStepEnum: int
{
    case ContactPartner = 1;
    case CustomerSelection = 2;
    case SystemSelection = 3;
    case ItemsSelection = 4;
    case Summary = 5;

    public function label(): string
    {
        return match ($this) {
            self::ContactPartner => 'Contact Partner',
            self::CustomerSelection => 'Customer Selection',
            self::SystemSelection => 'System Selection',
            self::ItemsSelection => 'Items Selection',
            self::Summary => 'Summary',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::ContactPartner => 'Select the responsible contact persons',
            self::CustomerSelection => 'Select the customer for this offer',
            self::SystemSelection => 'Select the product system',
            self::ItemsSelection => 'Add and configure items',
            self::Summary => 'Review and finalize the offer',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::ContactPartner => 'user-check',
            self::CustomerSelection => 'users',
            self::SystemSelection => 'box',
            self::ItemsSelection => 'shopping-cart',
            self::Summary => 'check-circle',
        };
    }
}
