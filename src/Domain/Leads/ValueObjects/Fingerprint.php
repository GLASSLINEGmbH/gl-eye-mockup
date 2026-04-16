<?php

declare(strict_types=1);

namespace Src\Domain\Leads\ValueObjects;

/**
 * Fingerprint value object for company deduplication.
 */
final readonly class Fingerprint
{
    public function __construct(
        private string $value,
    ) {}

    public function value(): string
    {
        return $this->value;
    }

    public function equals(Fingerprint $other): bool
    {
        return $this->value === $other->value;
    }

    public function __toString(): string
    {
        return $this->value;
    }
}
