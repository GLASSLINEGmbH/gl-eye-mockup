<?php

declare(strict_types=1);

namespace Src\Domain\Users\ValueObjects;

/**
 * User name value object.
 */
final readonly class UserName
{
    private string $firstName;

    private string $lastName;

    public function __construct(string $firstName, string $lastName)
    {
        $firstName = trim($firstName);
        $lastName = trim($lastName);

        if ($firstName === '') {
            throw new \InvalidArgumentException('First name cannot be empty.');
        }

        if (mb_strlen($firstName) > 191) {
            throw new \InvalidArgumentException('First name cannot exceed 191 characters.');
        }

        if ($lastName === '') {
            throw new \InvalidArgumentException('Last name cannot be empty.');
        }

        if (mb_strlen($lastName) > 191) {
            throw new \InvalidArgumentException('Last name cannot exceed 191 characters.');
        }

        $this->firstName = $firstName;
        $this->lastName = $lastName;
    }

    public function firstName(): string
    {
        return $this->firstName;
    }

    public function lastName(): string
    {
        return $this->lastName;
    }

    public function fullName(): string
    {
        return "{$this->firstName} {$this->lastName}";
    }

    public function initials(): string
    {
        return mb_strtoupper(mb_substr($this->firstName, 0, 1).mb_substr($this->lastName, 0, 1));
    }

    public function equals(self $other): bool
    {
        return $this->firstName === $other->firstName
            && $this->lastName === $other->lastName;
    }
}
