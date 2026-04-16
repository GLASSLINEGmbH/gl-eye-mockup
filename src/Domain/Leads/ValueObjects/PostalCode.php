<?php

declare(strict_types=1);

namespace Src\Domain\Leads\ValueObjects;

/**
 * Postal code value object.
 */
final readonly class PostalCode
{
    public function __construct(
        private string $value,
    ) {}

    public function value(): string
    {
        return $this->value;
    }

    public function isEmpty(): bool
    {
        return trim($this->value) === '';
    }

    public function __toString(): string
    {
        return $this->value;
    }
}
