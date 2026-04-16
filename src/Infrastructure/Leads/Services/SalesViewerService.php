<?php

declare(strict_types=1);

namespace Src\Infrastructure\Leads\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * HTTP client for SalesViewer API.
 * Fetches visitor sessions with company data.
 */
final class SalesViewerService
{
    private string $baseUrl = 'https://api.salesviewer.com/';

    /**
     * Fetch sessions from SalesViewer API.
     *
     * @param  array<string, mixed>  $params  Query parameters
     * @return array<string, mixed> Array with 'sessions' key
     */
    public function fetchSessions(array $params = []): array
    {
        $apiKey = config('services.salesviewer.key');

        if (! $apiKey) {
            Log::error('SalesViewer API key not configured');

            return ['sessions' => [], 'raw' => []];
        }

        $queryParams = array_merge([
            'from' => now()->startOfYear()->format('Y-m-d'),
            'to' => now()->format('Y-m-d'),
            'timezone' => 'Europe/Berlin',
            'locale' => 'de-DE',
            'page' => 1,
            'pageSize' => 1000,
            'includeHidden' => true,
            'includeCompany' => true,
            'includeCompanySector' => true,
            'includeVisits' => true,
        ], $params);

        try {
            $response = Http::withHeaders([
                'X-SV-APIKEY' => $apiKey,
            ])->timeout(30)->get($this->baseUrl.'sessions.json', $queryParams);

            if ($response->successful()) {
                $json = $response->json();

                return [
                    'sessions' => $json['items'] ?? $json['result'] ?? [],
                    'raw' => $json,
                ];
            }

            Log::error('SalesViewer API Error', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return ['sessions' => [], 'raw' => []];
        } catch (\Exception $e) {
            Log::error('SalesViewer API Exception', [
                'message' => $e->getMessage(),
                'exception' => get_class($e),
            ]);

            return ['sessions' => [], 'raw' => []];
        }
    }

    /**
     * Fetch sessions for a specific date range.
     */
    public function fetchSessionsForDateRange(string $from, string $to): array
    {
        return $this->fetchSessions([
            'from' => $from,
            'to' => $to,
        ]);
    }

    /**
     * Fetch recent sessions (last 7 days).
     */
    public function fetchRecentSessions(): array
    {
        return $this->fetchSessions([
            'from' => now()->subDays(7)->format('Y-m-d'),
            'to' => now()->format('Y-m-d'),
        ]);
    }
}
