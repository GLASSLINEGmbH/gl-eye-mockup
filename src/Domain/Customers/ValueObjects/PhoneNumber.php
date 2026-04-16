<?php

declare(strict_types=1);

namespace Src\Domain\Customers\ValueObjects;

final readonly class PhoneNumber
{
    public function __construct(
        public string $value
    ) {
        // Basic validation - remove spaces and ensure it's not empty
        $cleaned = preg_replace('/\s+/', '', $value);
        if (empty($cleaned)) {
            throw new \InvalidArgumentException('Phone number cannot be empty');
        }
    }

    public function __toString(): string
    {
        return $this->value;
    }

    /**
     * Get formatted phone number (removes spaces, dashes, etc.)
     */
    public function formatted(): string
    {
        return preg_replace('/[^0-9+]/', '', $this->value);
    }
}
