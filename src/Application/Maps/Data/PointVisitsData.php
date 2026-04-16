<?php

declare(strict_types=1);

namespace Src\Application\Maps\Data;

use Spatie\LaravelData\Data;

final class PointVisitsData extends Data
{
    public function __construct(
        public array $stats,
        public array $recentVisits
    ) {}
}
