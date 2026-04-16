<?php

declare(strict_types=1);

namespace Src\Domain\Leads\Services;

use Src\Domain\Leads\Enums\LeadPriority;

/**
 * Calculate lead priority based on engagement metrics.
 * Higher visits and longer duration = higher priority.
 */
final class LeadPriorityCalculator
{
    /**
     * Thresholds for priority calculation.
     */
    private const VERY_HIGH_VISITS = 20;

    private const VERY_HIGH_DURATION_SECS = 1200; // 20 minutes

    private const HIGH_VISITS = 5;

    private const HIGH_DURATION_SECS = 300; // 5 minutes

    private const MEDIUM_VISITS = 2;

    private const MEDIUM_DURATION_SECS = 120; // 2 minutes

    /**
     * Calculate priority based on visit count and session duration.
     */
    public function calculatePriority(int $visitsCount, int $durationSecs): LeadPriority
    {
        // Very High: BOTH visits AND duration must be high
        if ($visitsCount >= self::VERY_HIGH_VISITS && $durationSecs >= self::VERY_HIGH_DURATION_SECS) {
            return LeadPriority::VERY_HIGH;
        }

        // High: Good engagement
        if ($visitsCount >= self::HIGH_VISITS || $durationSecs >= self::HIGH_DURATION_SECS) {
            return LeadPriority::HIGH;
        }

        // Medium: Some engagement
        if ($visitsCount >= self::MEDIUM_VISITS || $durationSecs >= self::MEDIUM_DURATION_SECS) {
            return LeadPriority::MEDIUM;
        }

        // Low: Minimal engagement
        return LeadPriority::LOW;
    }

    /**
     * Calculate score for sorting (higher = better lead).
     */
    public function calculateScore(int $visitsCount, int $durationSecs): int
    {
        // Score formula: visits * 10 + duration_minutes
        $durationMinutes = intdiv($durationSecs, 60);

        return ($visitsCount * 10) + $durationMinutes;
    }
}
