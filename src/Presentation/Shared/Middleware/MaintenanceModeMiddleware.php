<?php

namespace Src\Presentation\Shared\Middleware;

use Carbon\Carbon;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class MaintenanceModeMiddleware
{
    /**
     * Allowed emails during maintenance.
     */
    private array $allowedEmails = [
        'adelin.huluban@glassline.de',
        'andrei.robu@glassline.de',
    ];

    /**
     * Maintenance window.
     */
    private string $start = '2026-01-22 22:00:00';

    private string $end = '2026-01-23 00:00:00';

    public function handle(Request $request, Closure $next): Response
    {
        $now = Carbon::now();
        $startTime = Carbon::parse($this->start);
        $endTime = Carbon::parse($this->end);

        // Check if we are currently in the maintenance window
        if ($now->between($startTime, $endTime)) {

            // Allow access to login routes so admins can sign in
            if ($request->is('login') || $request->is('login/*') || $request->is('logout')) {
                return $next($request);
            }

            // If user is authenticated
            if (auth()->check()) {
                $user = auth()->user();

                // If user is in the whitelist, allow access
                if (in_array($user->email, $this->allowedEmails)) {
                    return $next($request);
                }
            }

            // Otherwise, show maintenance page
            return response()->view('maintenance', [], 503);
        }

        return $next($request);
    }
}
