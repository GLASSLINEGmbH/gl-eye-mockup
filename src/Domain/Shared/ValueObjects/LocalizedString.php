<?php

declare(strict_types=1);

namespace Src\Domain\Shared\ValueObjects;

final class LocalizedString
{
    /** @param array<string, string> $translations */
    public function __construct(private readonly array $translations)
    {
        if ($translations === []) {
            throw new \InvalidArgumentException('LocalizedString requires at least one translation.');
        }
    }

    /**
     * @return array<string, string>
     */
    public function all(): array
    {
        return $this->translations;
    }

    public function valueFor(string $locale, string ...$fallbacks): string
    {
        if (isset($this->translations[$locale])) {
            return $this->translations[$locale];
        }

        foreach ($fallbacks as $fallback) {
            if ($fallback === '') {
                continue;
            }

            if (isset($this->translations[$fallback])) {
                return $this->translations[$fallback];
            }
        }

        return reset($this->translations);
    }

    /**
     * Check if all translation values are empty strings
     */
    public function isEmpty(): bool
    {
        foreach ($this->translations as $value) {
            if (trim($value) !== '') {
                return false;
            }
        }

        return true;
    }
}
