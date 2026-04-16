<?php

declare(strict_types=1);

namespace Src\Infrastructure\Maps\Providers;

use Illuminate\Support\ServiceProvider;
use Src\Domain\Maps\Entities\MapVisit;
use Src\Domain\Maps\Observers\MapVisitObserver;

final class MapServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        MapVisit::observe(MapVisitObserver::class);

        if ($this->app->runningInConsole()) {
            $this->commands([
                \Src\Infrastructure\Maps\Commands\SyncMapVisitsCommand::class,
            ]);
        }
    }
}
