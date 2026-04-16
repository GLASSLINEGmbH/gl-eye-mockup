<?php

declare(strict_types=1);

namespace Src\Domain\Analytics\ValueObjects;

use Carbon\Carbon;
use InvalidArgumentException;

final readonly class DateRange
{
    public function __construct(
        public Carbon $start,
        public Carbon $end,
        public string $preset = '7'
    ) {
        if ($this->start->isAfter($this->end)) {
            throw new InvalidArgumentException('Start date must be before or equal to end date');
        }

        if (! in_array($preset, ['7', '30', '90', '180', 'custom'], true)) {
            throw new InvalidArgumentException('Invalid preset value');
        }
    }

    public static function fromPreset(string $preset): self
    {
        $end = Carbon::now()->endOfDay();
        $start = match ($preset) {
            '7' => Carbon::now()->subDays(7)->startOfDay(),
            '30' => Carbon::now()->subDays(30)->startOfDay(),
            '90' => Carbon::now()->subDays(90)->startOfDay(),
            '180' => Carbon::now()->subDays(180)->startOfDay(),
            default => throw new InvalidArgumentException("Invalid preset: {$preset}"),
        };

        return new self($start, $end, $preset);
    }

    public static function fromDates(string $startDate, string $endDate): self
    {
        return new self(
            Carbon::parse($startDate)->startOfDay(),
            Carbon::parse($endDate)->endOfDay(),
            'custom'
        );
    }

    public static function last7Days(): self
    {
        return self::fromPreset('7');
    }

    public static function last30Days(): self
    {
        return self::fromPreset('30');
    }

    public static function last90Days(): self
    {
        return self::fromPreset('90');
    }

    public static function last180Days(): self
    {
        return self::fromPreset('180');
    }

    public function getDays(): int
    {
        return (int) $this->start->diffInDays($this->end);
    }

    public function getPreviousPeriod(): self
    {
        $days = $this->getDays();
        // If it's 0 days (same start and end), we sub 1 day to avoid overlapping?
        // Actually diffInDays of same date is 0.
        // Standard behavior: if 7 days, sub 7 days from start.
        $duration = $this->start->diffInSeconds($this->end);

        $newEnd = $this->start->copy()->subSecond();
        $newStart = $newEnd->copy()->subSeconds((int) $duration);

        return new self($newStart, $newEnd, $this->preset);
    }

    public function toArray(): array
    {
        return [
            'start' => $this->start->toDateString(),
            'end' => $this->end->toDateString(),
            'preset' => $this->preset,
        ];
    }
}
