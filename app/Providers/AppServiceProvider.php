<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Register CQRS buses
        $this->app->singleton(
            \Src\Application\Bus\Contracts\CommandBusContract::class,
            \Src\Application\Bus\IlluminateCommandBus::class
        );

        $this->app->singleton(
            \Src\Application\Bus\Contracts\QueryBusContract::class,
            \Src\Application\Bus\IlluminateQueryBus::class
        );

        // Register repositories
        $this->app->bind(
            \Src\Domain\TermsPackages\Repositories\TermsPackageRepositoryInterface::class,
            \Src\Infrastructure\TermsPackages\Repositories\EloquentTermsPackageRepository::class
        );

        $this->app->bind(
            \Src\Domain\Maps\Repositories\MapDataRepositoryInterface::class,
            \Src\Infrastructure\Maps\Repositories\EloquentMapDataRepository::class
        );

        $this->app->bind(
            \Src\Domain\Workspace\Repositories\WorkspaceRepositoryInterface::class,
            \Src\Infrastructure\Workspace\Repositories\EloquentWorkspaceRepository::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Disable API Resource wrapping
        \Illuminate\Http\Resources\Json\JsonResource::withoutWrapping();

        // Route model binding for users
        \Illuminate\Support\Facades\Route::model('user', \Src\Domain\Users\Entities\User::class);

        // Configure Browsershot global settings (Chrome/Node paths)
        if (env('PUPPETEER_CACHE_DIR')) {
            $cacheDir = env('PUPPETEER_CACHE_DIR');
            $chromePath = env('PUPPETEER_EXECUTABLE_PATH');

            // Try to find Chrome if path not explicitly set
            if (! $chromePath || ! file_exists($chromePath)) {
                // Check for the correct structure: chrome-headless-shell/linux-*/chrome-headless-shell-linux64/chrome-headless-shell
                $chromePaths = glob($cacheDir.'/chrome-headless-shell/linux-*/chrome-headless-shell-linux64/chrome-headless-shell');
                $chromePath = $chromePaths[0] ?? null;
            }

            // Verify the executable exists and is executable
            if ($chromePath && file_exists($chromePath) && is_executable($chromePath)) {
                // Set environment variable that Browsershot reads
                putenv("BROWSERSHOT_CHROME_PATH={$chromePath}");
                $_ENV['BROWSERSHOT_CHROME_PATH'] = $chromePath;
            }
        }

        // Set Node and NPM binaries and update PATH for Browsershot
        $nodeBinary = env('BROWSERSHOT_NODE_BINARY', '/usr/bin/node');
        $npmBinary = env('BROWSERSHOT_NPM_BINARY', '/usr/bin/npm');
        $binDir = dirname($nodeBinary);

        if ($binDir && file_exists($binDir)) {
            $currentPath = getenv('PATH');
            putenv("PATH={$binDir}:{$currentPath}");
            $_ENV['PATH'] = "{$binDir}:{$currentPath}";
        }

        putenv("BROWSERSHOT_NODE_BINARY={$nodeBinary}");
        $_ENV['BROWSERSHOT_NODE_BINARY'] = $nodeBinary;

        putenv("BROWSERSHOT_NPM_BINARY={$npmBinary}");
        $_ENV['BROWSERSHOT_NPM_BINARY'] = $npmBinary;
    }
}
