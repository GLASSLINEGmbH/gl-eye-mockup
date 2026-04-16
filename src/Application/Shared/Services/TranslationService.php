<?php

declare(strict_types=1);

namespace Src\Application\Shared\Services;

/**
 * Service for retrieving translated values from JSON translation arrays.
 */
class TranslationService
{
    private const DEFAULT_LOCALE = 'de';

    /**
     * Get translated value from translations array with fallback chain.
     *
     * Fallback chain: requested locale → default locale (de) → fallback value
     *
     * @param  array<string, string>|null  $translations  Translation array (locale => value)
     * @param  string  $locale  Requested locale
     * @param  string|null  $fallback  Fallback value if no translation found
     * @return string Translated value or fallback
     */
    public function getTranslatedValue(
        ?array $translations,
        string $locale,
        ?string $fallback = null
    ): string {
        if (empty($translations) || ! is_array($translations)) {
            return $fallback ?? '';
        }

        // Try requested locale first
        if (isset($translations[$locale]) && ! empty($translations[$locale])) {
            return (string) $translations[$locale];
        }

        // Fallback to default locale (de)
        if ($locale !== self::DEFAULT_LOCALE && isset($translations[self::DEFAULT_LOCALE])) {
            return (string) $translations[self::DEFAULT_LOCALE];
        }

        // Fallback to first available translation
        if (! empty($translations)) {
            $firstValue = reset($translations);
            if (! empty($firstValue)) {
                return (string) $firstValue;
            }
        }

        // Final fallback
        return $fallback ?? '';
    }
}
