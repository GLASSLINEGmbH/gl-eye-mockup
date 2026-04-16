<?php

namespace Src\Application\TermsPackages\Providers;

use Illuminate\Support\ServiceProvider;

class TermsPackagesApplicationServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Register shared service as singleton
        $this->app->singleton(
            \Src\Application\TermsPackages\Services\TermsPackagesService::class
        );
    }

    public function boot(): void
    {
        //
    }
}
