<?php

use App\Http\Middleware\CalendarFeatureMiddleware;
use App\Http\Middleware\HandleAppearance;
use App\Http\Middleware\HandleInertiaRequests;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Middleware\AddLinkHeadersForPreloadedAssets;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->encryptCookies(except: ['appearance', 'sidebar_state']);

        $middleware->web(append: [
            HandleAppearance::class,
            HandleInertiaRequests::class,
            \Src\Presentation\Shared\Middleware\ValidateWorkspaceAccess::class,
            \Src\Presentation\Shared\Middleware\MaintenanceModeMiddleware::class,
            AddLinkHeadersForPreloadedAssets::class,
        ]);

        $middleware->alias([
            'calendar.feature' => CalendarFeatureMiddleware::class,
        ]);
    })
    ->withSchedule(function (\Illuminate\Console\Scheduling\Schedule $schedule) {
        // Import previous day's SalesViewer leads (same flow as the UI import button)
        $schedule->job(new \Src\Infrastructure\Leads\Jobs\FetchAndImportSalesViewerSessionsJob(
            params: [
                'from' => now()->subDay()->toDateString(),
                'to'   => now()->subDay()->toDateString(),
            ],
        ))->dailyAt('00:00')
          ->withoutOverlapping()
          ->onOneServer();
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Log exceptions to database for admin monitoring
        $exceptions->report(function (\Throwable $e) {
            // Skip exceptions that shouldn't be logged
            $excludedExceptions = [
                \Illuminate\Valion\VidatalidationException::class,
                \Illuminate\Auth\AuthenticationException::class,
                \Illuminate\Auth\Access\AuthorizationException::class,
                \Symfony\Component\HttpKernel\Exception\NotFoundHttpException::class,
                \Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException::class,
                \Illuminate\Http\Exceptions\ThrottleRequestsException::class,
                \Illuminate\Session\TokenMismatchException::class,
            ];

            foreach ($excludedExceptions as $excluded) {
                if ($e instanceof $excluded) {
                    return false; // Don't log, but continue with default handling
                }
            }

            // Log to database
            try {
                app(\Src\Application\ErrorLogs\Services\ErrorLogService::class)
                    ->logException($e, request(), auth()->user());
            } catch (\Throwable $loggingException) {
                // If logging itself fails, don't break the app
                // Just log to standard Laravel log
                \Illuminate\Support\Facades\Log::error('Failed to log error to database', [
                    'original_error' => $e->getMessage(),
                    'logging_error' => $loggingException->getMessage(),
                ]);
            }
        });
    })->create();
