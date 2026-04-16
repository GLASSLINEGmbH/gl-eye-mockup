<?php

declare(strict_types=1);

namespace Src\Domain\Shared\ValueObjects;

/**
 * Currency value object.
 * Represents a currency with code and symbol.
 */
final class Currency
{
    public function __construct(
        private readonly CurrencyId $id,
        private readonly string $code,
        private readonly ?string $symbol = null,
        private readonly int $fraction = 2,
    ) {
        if (empty($code)) {
            throw new \InvalidArgumentException('Currency code cannot be empty.');
        }

        if (strlen($code) > 8) {
            throw new \InvalidArgumentException('Currency code must be 8 characters or less.');
        }

        if ($fraction < 0 || $fraction > 10) {
            throw new \InvalidArgumentException('Currency fraction must be between 0 and 10.');
        }
    }

    public function id(): CurrencyId
    {
        return $this->id;
    }

    public function code(): string
    {
        return $this->code;
    }

    public function symbol(): ?string
    {
        return $this->symbol;
    }

    /**
     * Number of decimal places for this currency
     */
    public function fraction(): int
    {
        return $this->fraction;
    }
}
