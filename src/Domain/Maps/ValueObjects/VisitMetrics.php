<?php

declare(strict_types=1);

namespace Src\Domain\Maps\ValueObjects;

final readonly class VisitMetrics
{
    public function __construct(
        public int $totalVisits,
        public int $customerVisits,
        public int $leadVisits,
        public int $boxesGiven,
        public float $averageVisitsPerDay
    ) {}

    public function getBoxDistributionRate(): float
    {
        if ($this->totalVisits === 0) {
            return 0.0;
        }

        return ($this->boxesGiven / $this->totalVisits) * 100;
    }

    public function toArray(): array
    {
        return [
            'totalVisits' => $this->totalVisits,
            'customerVisits' => $this->customerVisits,
            'leadVisits' => $this->leadVisits,
            'boxesGiven' => $this->boxesGiven,
            'averageVisitsPerDay' => $this->averageVisitsPerDay,
            'boxDistributionRate' => $this->getBoxDistributionRate(),
        ];
    }
}
