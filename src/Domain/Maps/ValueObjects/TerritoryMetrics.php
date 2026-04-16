<?php

declare(strict_types=1);

namespace Src\Domain\Maps\ValueObjects;

final readonly class TerritoryMetrics
{
    public function __construct(
        public int $totalLocations,
        public int $visitedLocations,
        public int $unvisitedLocations,
        public float $coveragePercentage
    ) {}

    public static function fromCounts(int $totalLocations, int $visitedLocations): self
    {
        $unvisited = $totalLocations - $visitedLocations;
        $coverage = $totalLocations > 0 ? ($visitedLocations / $totalLocations) * 100 : 0.0;

        return new self(
            $totalLocations,
            $visitedLocations,
            $unvisited,
            $coverage
        );
    }

    public function toArray(): array
    {
        return [
            'totalLocations' => $this->totalLocations,
            'visitedLocations' => $this->visitedLocations,
            'unvisitedLocations' => $this->unvisitedLocations,
            'coveragePercentage' => $this->coveragePercentage,
        ];
    }
}
