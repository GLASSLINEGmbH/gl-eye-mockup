<?php

declare(strict_types=1);

namespace Src\Domain\Customers\Enums;

enum AddressType: string
{
    case Billing = 'billing';
    case Shipping = 'shipping';
    case Both = 'both';

    public function label(): string
    {
        return match ($this) {
            self::Billing => 'Billing Address',
            self::Shipping => 'Shipping Address',
            self::Both => 'Billing & Shipping',
        };
    }
}
