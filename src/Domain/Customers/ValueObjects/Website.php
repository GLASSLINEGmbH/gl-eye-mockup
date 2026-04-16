<?php

declare(strict_types=1);

namespace Src\Domain\Customers\ValueObjects;

final readonly class Website
{
    public function __construct(
        public string $value
    ) {
        if (! filter_var($value, FILTER_VALIDATE_URL)) {
            throw new \InvalidArgumentException("Invalid website URL: {$value}");
        }
    }

    public function __toString(): string
    {
        return $this->value;
    }
}
