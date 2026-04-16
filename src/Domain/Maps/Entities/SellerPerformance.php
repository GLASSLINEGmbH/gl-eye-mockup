<?php

declare(strict_types=1);

namespace Src\Domain\Maps\Entities;

/**
 * SellerPerformance Entity
 *
 * Represents aggregated performance metrics for a seller.
 * This is NOT an Eloquent model - it's a pure domain entity for analytics.
 */
final readonly class SellerPerformance
{
    public function __construct(
        public int $userId,
        public string $userName,
        public int $totalVisits,
        public int $uniqueLocationsVisited,
        public int $boxesDistributed,
        public float $noteCompletionRate,
        public int $customerVisits,
        public int $leadVisits,
        public int $onSiteVisits,
        public int $telephoneCalls,
        public int $emailInteractions,
        public int $onlineMeetings,
        public int $otherInteractions,
        public float $visitFrequency, // Visits per day
        public ?string $lastVisitDate,
        public float $territoryCoveragePercentage,
        public int $participatedVisits = 0
    ) {}

    public function toArray(): array
    {
        return [
            'userId' => $this->userId,
            'userName' => $this->userName,
            'totalVisits' => $this->totalVisits,
            'uniqueLocations' => $this->uniqueLocationsVisited,
            'boxesDistributed' => $this->boxesDistributed,
            'noteCompletionRate' => $this->noteCompletionRate,
            'customerVisits' => $this->customerVisits,
            'leadVisits' => $this->leadVisits,
            'onSiteVisits' => $this->onSiteVisits,
            'telephoneCalls' => $this->telephoneCalls,
            'emailInteractions' => $this->emailInteractions,
            'onlineMeetings' => $this->onlineMeetings,
            'otherInteractions' => $this->otherInteractions,
            'visitFrequency' => $this->visitFrequency,
            'lastVisitDate' => $this->lastVisitDate,
            'territoryCoverage' => $this->territoryCoveragePercentage,
            'participatedVisits' => $this->participatedVisits,
        ];
    }

    public function getConversionRate(): float
    {
        if ($this->leadVisits === 0) {
            return 0.0;
        }

        return ($this->customerVisits / ($this->customerVisits + $this->leadVisits)) * 100;
    }
}
