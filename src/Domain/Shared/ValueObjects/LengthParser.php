<?php

declare(strict_types=1);

namespace Src\Domain\Shared\ValueObjects;

/**
 * Utility for parsing length strings to meters.
 * Single source of truth for length parsing logic across domain and controllers.
 */
final class LengthParser
{
    /**
     * Parse length string to meters.
     * Supports formats like "3m", "3000" (assumed mm), "3000mm", "3.000 mm" (3000 mm), etc.
     *
     * @param  string  $length  - The length string to parse
     * @return float Length in meters (0 if invalid)
     */
    public static function parseToMeters(string $length): float
    {
        $trimmed = trim($length);

        // Try to match explicit meters (e.g., "3m", "3.5m")
        if (preg_match('/^([0-9]+(?:\.[0-9]+)?)\s*m\b/i', $trimmed, $matches)) {
            return (float) $matches[1];
        }

        // Check if it contains 'mm' (millimeters)
        $hasMm = stripos($trimmed, 'mm') !== false;

        // Extract numeric value - handle both decimal and thousand separator formats
        // "3.000 mm" should be 3000, "3,5 mm" should be 3.5
        $numericStr = preg_replace('/[^0-9.,]/', '', $trimmed);

        // If contains both dot and comma, assume dot is thousand separator and comma is decimal
        // Otherwise, if only dot and value suggests it's a thousand separator (e.g., "3.000"), treat it as such
        $numericValue = 0.0;
        if (str_contains($numericStr, '.') && str_contains($numericStr, ',')) {
            // Format like "3.000,5" - dot is thousand, comma is decimal
            $numericStr = str_replace('.', '', $numericStr);
            $numericStr = str_replace(',', '.', $numericStr);
            $numericValue = (float) $numericStr;
        } elseif (str_contains($numericStr, '.')) {
            // Check if dot is likely a thousand separator (e.g., "3.000" with exactly 3 digits after dot)
            $parts = explode('.', $numericStr);
            if (count($parts) === 2 && strlen($parts[1]) === 3 && $hasMm) {
                // Likely thousand separator: "3.000" = 3000
                $numericValue = (float) ($parts[0].$parts[1]);
            } else {
                // Likely decimal separator
                $numericValue = (float) $numericStr;
            }
        } elseif (str_contains($numericStr, ',')) {
            // Comma as decimal separator
            $numericValue = (float) str_replace(',', '.', $numericStr);
        } else {
            $numericValue = (float) $numericStr;
        }

        if ($numericValue <= 0) {
            return 0.0;
        }

        // If contains 'mm', convert from millimeters to meters
        if ($hasMm) {
            return $numericValue / 1000.0;
        }

        // If value is >= 100 and no unit specified, assume millimeters
        if ($numericValue >= 100) {
            return $numericValue / 1000.0;
        }

        // Otherwise, assume it's already in meters
        return $numericValue;
    }
}
