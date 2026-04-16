<?php

declare(strict_types=1);

namespace Src\Domain\Users\ValueObjects;

/**
 * User locale value object.
 */
final readonly class UserLocale
{
    private const SUPPORTED_LOCALES = ['de', 'en', 'ro', 'pl', 'bg', 'ru', 'fr', 'cs', 'it', 'ka'];

    private const DEFAULT_LOCALE = 'de';

    private string $value;

    public function __construct(string $locale)
    {
        $normalized = strtolower(trim($locale));

        // Handle variants like 'de-DE' or 'en_GB' -> extract primary code
        if (str_contains($normalized, '-')) {
            $normalized = explode('-', $normalized)[0];
        }

        if (str_contains($normalized, '_')) {
            $normalized = explode('_', $normalized)[0];
        }

        if (! in_array($normalized, self::SUPPORTED_LOCALES, true)) {
            $normalized = self::DEFAULT_LOCALE;
        }

        $this->value = $normalized;
    }

    public static function default(): self
    {
        return new self(self::DEFAULT_LOCALE);
    }

    public static function supportedLocales(): array
    {
        return self::SUPPORTED_LOCALES;
    }

    public function value(): string
    {
        return $this->value;
    }

    public function equals(self $other): bool
    {
        return $this->value === $other->value;
    }
}
