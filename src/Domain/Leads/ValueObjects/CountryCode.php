<?php

declare(strict_types=1);

namespace Src\Domain\Leads\ValueObjects;

/**
 * Country code value object (ISO 3166-1 alpha-2).
 */
final readonly class CountryCode
{
    public function __construct(
        private string $value,
    ) {}

    public function value(): string
    {
        return strtoupper($this->value);
    }

    public function isEmpty(): bool
    {
        return trim($this->value) === '';
    }

    public function isGerman(): bool
    {
        return in_array($this->value(), ['DE', 'AT', 'CH']);
    }

    public function __toString(): string
    {
        return $this->value();
    }
}
