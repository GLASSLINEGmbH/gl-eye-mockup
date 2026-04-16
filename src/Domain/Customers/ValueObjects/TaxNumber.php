<?php

declare(strict_types=1);

namespace Src\Domain\Customers\ValueObjects;

final readonly class TaxNumber
{
    public function __construct(
        public string $value
    ) {
        $cleaned = trim($value);
        if (empty($cleaned)) {
            throw new \InvalidArgumentException('Tax number cannot be empty');
        }
    }

    public function __toString(): string
    {
        return $this->value;
    }
}
