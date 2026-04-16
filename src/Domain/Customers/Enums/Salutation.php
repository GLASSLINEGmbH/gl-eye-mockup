<?php

declare(strict_types=1);

namespace Src\Domain\Customers\Enums;

enum Salutation: string
{
    case Mr = 'mr';
    case Mrs = 'mrs';
    case Ms = 'ms';
    case Dr = 'dr';
    case Prof = 'prof';
    case None = 'none';

    public function label(): string
    {
        return match ($this) {
            self::Mr => 'Mr.',
            self::Mrs => 'Mrs.',
            self::Ms => 'Ms.',
            self::Dr => 'Dr.',
            self::Prof => 'Prof.',
            self::None => '',
        };
    }
}
