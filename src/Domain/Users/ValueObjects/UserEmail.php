<?php

declare(strict_types=1);

namespace Src\Domain\Users\ValueObjects;

/**
 * User email value object.
 */
final readonly class UserEmail
{
    private string $value;

    public function __construct(string $email)
    {
        $normalized = strtolower(trim($email));

        if ($normalized === '') {
            throw new \InvalidArgumentException('Email cannot be empty.');
        }

        if (! filter_var($normalized, FILTER_VALIDATE_EMAIL)) {
            throw new \InvalidArgumentException('Invalid email format.');
        }

        $this->value = $normalized;
    }

    public function value(): string
    {
        return $this->value;
    }

    public function equals(self $other): bool
    {
        return $this->value === $other->value;
    }

    public function domain(): string
    {
        return substr($this->value, strpos($this->value, '@') + 1);
    }
}
