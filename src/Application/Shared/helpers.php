<?php

declare(strict_types=1);

use Src\Application\Shared\Services\LocaleContextService;

if (! function_exists('get_current_locale')) {
    /**
     * Get the current locale from authenticated user or default.
     *
     * @return string Current locale code (e.g., 'de', 'en')
     */
    function get_current_locale(): string
    {
        $service = app(LocaleContextService::class);

        return $service->getCurrentLocale();
    }
}
