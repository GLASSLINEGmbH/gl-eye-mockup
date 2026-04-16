<?php

declare(strict_types=1);

namespace Src\Application\Leads\Data;

use Spatie\LaravelData\Attributes\MapName;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Mappers\SnakeCaseMapper;

#[MapName(SnakeCaseMapper::class)]
final class LeadMetricsData extends Data
{
    public function __construct(
        public int $totalSessions,
        public int $totalVisits,
        public string $totalDurationFormatted,
    ) {}
}
