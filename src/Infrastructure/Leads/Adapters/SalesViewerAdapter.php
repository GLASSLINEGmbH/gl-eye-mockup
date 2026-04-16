<?php

declare(strict_types=1);

namespace Src\Infrastructure\Leads\Adapters;

use Src\Infrastructure\Leads\Services\SalesViewerService;

/**
 * Adapter for SalesViewer API.
 * Provides clean interface for Application layer.
 */
class SalesViewerAdapter
{
    public function __construct(
        private readonly SalesViewerService $salesViewerService,
    ) {}

    /**
     * Fetch sessions from SalesViewer API.
     *
     * @param  array<string, mixed>  $params  Query parameters
     * @return array<string, mixed> Array with 'sessions' key
     */
    public function fetchSessions(array $params = []): array
    {
        return $this->salesViewerService->fetchSessions($params);
    }

    /**
     * Fetch sessions for a specific date range.
     */
    public function fetchSessionsForDateRange(string $from, string $to): array
    {
        return $this->salesViewerService->fetchSessionsForDateRange($from, $to);
    }

    /**
     * Fetch recent sessions (last 7 days).
     */
    public function fetchRecentSessions(): array
    {
        return $this->salesViewerService->fetchRecentSessions();
    }
}
