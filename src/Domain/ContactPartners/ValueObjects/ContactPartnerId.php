<?php

declare(strict_types=1);

namespace Src\Domain\ContactPartners\ValueObjects;

/**
 * ContactPartner ID value object.
 */
final readonly class ContactPartnerId
{
    public function __construct(private int $value)
    {
        if ($value <= 0) {
            throw new \InvalidArgumentException('ContactPartnerId must be a positive integer.');
        }
    }

    public function value(): int
    {
        return $this->value;
    }

    public function equals(self $other): bool
    {
        return $this->value === $other->value;
    }
}
