<?php

declare(strict_types=1);

namespace Src\Domain\Shared\ValueObjects;

/**
 * Money value object.
 * Represents an amount of money with currency.
 */
final class Money
{
    public function __construct(
        private readonly float $amount,
        private readonly CurrencyId $currencyId,
    ) {
        if ($amount < 0) {
            throw new \InvalidArgumentException('Money amount cannot be negative.');
        }
    }

    public function amount(): float
    {
        return $this->amount;
    }

    public function currencyId(): CurrencyId
    {
        return $this->currencyId;
    }

    /**
     * Create from cents/centesimal units (e.g., store 1999 for 19.99 EUR)
     */
    public static function fromCents(int $cents, CurrencyId $currencyId): self
    {
        return new self($cents / 100, $currencyId);
    }

    /**
     * Get amount in cents/centesimal units
     */
    public function toCents(): int
    {
        return (int) round($this->amount * 100);
    }

    /**
     * Add another money amount (must be same currency)
     */
    public function add(self $other): self
    {
        if ($this->currencyId->value() !== $other->currencyId->value()) {
            throw new \InvalidArgumentException('Cannot add money with different currencies.');
        }

        return new self($this->amount + $other->amount, $this->currencyId);
    }

    /**
     * Multiply by a factor
     */
    public function multiply(float $factor): self
    {
        if ($factor < 0) {
            throw new \InvalidArgumentException('Multiplication factor cannot be negative.');
        }

        return new self($this->amount * $factor, $this->currencyId);
    }
}
