<?php

declare(strict_types=1);

namespace Src\Domain\Maps\Services;

use Src\Domain\Maps\Enums\MarkerColor;

final readonly class ColorDeterminationService
{
    /**
     * Determine marker colors for a customer based on revenue and orders.
     *
     * @param  array<int, float>  $revenueByYear  [year => revenue]
     * @return array<string> Array of color strings
     */
    public function determineColors(
        int $totalOrders,
        array $revenueByYear,
        bool $isAlsoLead = false
    ): array {
        $colors = [];
        $currentYear = (int) now()->year;

        $revenueCurrentYear = (float) ($revenueByYear[$currentYear] ?? 0);
        $revenuePreviousYear = (float) ($revenueByYear[$currentYear - 1] ?? 0);
        $revenueTwoYearsAgo = (float) ($revenueByYear[$currentYear - 2] ?? 0);
        $revenueThreeYearsAgo = (float) ($revenueByYear[$currentYear - 3] ?? 0);
        $revenueFourYearsAgo = (float) ($revenueByYear[$currentYear - 4] ?? 0);
        $revenueFiveYearsAgo = (float) ($revenueByYear[$currentYear - 5] ?? 0);
        $revenueSixYearsAgo = (float) ($revenueByYear[$currentYear - 6] ?? 0);

        $hasAnyRevenue = collect($revenueByYear)->contains(fn ($value) => (float) $value > 0);

        // Red: Only if customer has NO revenue in ANY year AND 0 orders AND is NOT a lead
        if ($totalOrders === 0 && ! $hasAnyRevenue && ! $isAlsoLead) {
            $colors[] = MarkerColor::Red->value;
        }

        // Green: current fiscal year revenue
        if ($revenueCurrentYear > 0) {
            $colors[] = MarkerColor::Green->value;
        }

        // Blue: previous 1-2 years, only if current year has no revenue
        if ($revenueCurrentYear <= 0.0 && ($revenuePreviousYear > 0 || $revenueTwoYearsAgo > 0)) {
            $colors[] = MarkerColor::Blue->value;
        }

        // Orange: older historical revenue (3-6 years back)
        if (
            $revenueThreeYearsAgo > 0 ||
            $revenueFourYearsAgo > 0 ||
            $revenueFiveYearsAgo > 0 ||
            $revenueSixYearsAgo > 0
        ) {
            $colors[] = MarkerColor::Orange->value;
        }

        // Yellow: Always add if customer is also a lead
        if ($isAlsoLead) {
            $colors[] = MarkerColor::Yellow->value;
        }

        // If no colors assigned yet and is a lead, ensure yellow
        if (empty($colors) && $isAlsoLead) {
            $colors[] = MarkerColor::Yellow->value;
        }

        // If still no colors assigned (e.g. customer with old history or no revenue data), default to Red
        if (empty($colors)) {
            $colors[] = MarkerColor::Red->value;
        }

        return array_unique($colors);
    }

    /**
     * Determine color for a lead (always yellow).
     *
     * @return array<string>
     */
    public function determineLeadColor(): array
    {
        return [MarkerColor::Yellow->value];
    }
}
