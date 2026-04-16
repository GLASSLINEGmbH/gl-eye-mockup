<?php

declare(strict_types=1);

namespace Src\Domain\Shared\ValueObjects;

/**
 * Value Object representing a date range.
 */
final class DateRange
{
    public function __construct(
        private readonly \DateTimeImmutable $start,
        private readonly \DateTimeImmutable $end,
    ) {
        if ($this->start > $this->end) {
            throw new \InvalidArgumentException('Start date must be before or equal to end date.');
        }
    }

    public function start(): \DateTimeImmutable
    {
        return $this->start;
    }

    public function end(): \DateTimeImmutable
    {
        return $this->end;
    }

    /**
     * Create a DateRange from timeframe string and optional custom dates.
     *
     * @param  string  $timeframe  One of: '7d', '30d', '90d', 'all', 'custom'
     * @param  string|null  $startDate  Custom start date in 'Y-m-d' format (required if timeframe is 'custom')
     * @param  string|null  $endDate  Custom end date in 'Y-m-d' format (required if timeframe is 'custom')
     */
    public static function fromTimeframe(
        string $timeframe,
        ?string $startDate = null,
        ?string $endDate = null
    ): self {
        $now = new \DateTimeImmutable;
        $end = $now->setTime(23, 59, 59);

        // If custom dates are provided, use them
        if ($startDate !== null && $endDate !== null) {
            $start = \DateTimeImmutable::createFromFormat('Y-m-d', $startDate);
            $endParsed = \DateTimeImmutable::createFromFormat('Y-m-d', $endDate);
            if ($start !== false && $endParsed !== false) {
                return new self(
                    $start->setTime(0, 0, 0),
                    $endParsed->setTime(23, 59, 59)
                );
            }
        }

        // Otherwise, use timeframe presets
        $start = match ($timeframe) {
            '7d' => $now->modify('-7 days'),
            '30d' => $now->modify('-30 days'),
            '90d' => $now->modify('-90 days'),
            'all' => \DateTimeImmutable::createFromFormat('Y-m-d', '2020-01-01') ?: $now->modify('-365 days'),
            default => $now->modify('-30 days'), // Default to 30 days
        };

        return new self(
            $start->setTime(0, 0, 0),
            $end
        );
    }
}
