<?php

declare(strict_types=1);

namespace Src\Domain\Users\ValueObjects;

use Illuminate\Support\Facades\Hash;

/**
 * User password hash value object.
 */
final readonly class UserPasswordHash
{
    private string $hash;

    private function __construct(string $hash)
    {
        $this->hash = $hash;
    }

    /**
     * Create from a plain text password (hashes it).
     */
    public static function fromPlainText(string $password): self
    {
        if (mb_strlen($password) < 8) {
            throw new \InvalidArgumentException('Password must be at least 8 characters.');
        }

        return new self(Hash::make($password));
    }

    /**
     * Restore from an existing hash (for hydration from database).
     */
    public static function fromHash(string $hash): self
    {
        if ($hash === '') {
            throw new \InvalidArgumentException('Password hash cannot be empty.');
        }

        return new self($hash);
    }

    public function hash(): string
    {
        return $this->hash;
    }

    public function verify(string $plainPassword): bool
    {
        return Hash::check($plainPassword, $this->hash);
    }

    public function needsRehash(): bool
    {
        return Hash::needsRehash($this->hash);
    }

    public function equals(self $other): bool
    {
        return $this->hash === $other->hash;
    }
}
