<?php

declare(strict_types=1);

namespace Src\Domain\Customers\ValueObjects;

use Src\Domain\Customers\Exceptions\InvalidEmailException;

final readonly class Email
{
    public function __construct(
        public string $value
    ) {
        if (! filter_var($value, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidEmailException("Invalid email address: {$value}");
        }
    }

    public function __toString(): string
    {
        return $this->value;
    }

    public function equals(Email $other): bool
    {
        return strtolower($this->value) === strtolower($other->value);
    }
}
