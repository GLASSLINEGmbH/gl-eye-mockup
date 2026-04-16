<?php

declare(strict_types=1);

namespace Src\Application\Shared\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Service for managing locale context in the application.
 */
class LocaleContextService
{
    private const DEFAULT_LOCALE = 'de';

    /**
     * Get current locale from authenticated user or default.
     */
    public function getCurrentLocale(?Request $request = null): string
    {
        $request = $request ?? request();

        // Get locale from authenticated user
        $user = $request->user() ?? Auth::user();
        if ($user && method_exists($user, 'locale')) {
            $locale = $user->locale();
            if (! empty($locale)) {
                return $locale;
            }
        }

        // Fallback to app locale or default
        return app()->getLocale() ?: self::DEFAULT_LOCALE;
    }

    /**
     * Set locale in request context (useful for testing/CLI).
     */
    public function setLocale(string $locale): void
    {
        app()->setLocale($locale);
    }
}
