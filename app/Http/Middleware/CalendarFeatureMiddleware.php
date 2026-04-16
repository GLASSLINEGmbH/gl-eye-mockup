<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CalendarFeatureMiddleware
{
    /**
     * Handle an incoming request.
     *
     * Allows access if:
     * - Calendar feature is enabled globally, OR
     * - User is Admin or Super Admin
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        // Allow if feature is enabled globally
        if (config('features.calendar_enabled', false)) {
            return $next($request);
        }

        // Allow Admin and Super Admin even when feature is disabled
        if ($user && $user->hasAnyRole(['Admin', 'Super Admin'])) {
            return $next($request);
        }

        // Feature disabled and user is not admin - deny access
        abort(403, 'Calendar feature is currently disabled.');
    }
}
