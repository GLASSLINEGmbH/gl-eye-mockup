<?php

declare(strict_types=1);

namespace Src\Application\ErrorLogs\Data;

use Spatie\LaravelData\Data;

/**
 * DTO for error statistics.
 */
final class ErrorLogStatisticsData extends Data
{
    public function __construct(
        public readonly int $total,
        /** @var array<string, int> */
        public readonly array $bySeverity,
        /** @var array<string, int> */
        public readonly array $byStatus,
        public readonly int $today,
        public readonly int $thisWeek,
        public readonly int $thisMonth,
        public readonly float $resolutionRate,
        /** @var array<int, array{id: int, message: string, occurrences: int, severity: string}> */
        public readonly array $topRecurring,
        /** @var array<string, int> */
        public readonly array $byHour,
        public readonly int $openCount,
        public readonly int $criticalCount,
    ) {}
}
