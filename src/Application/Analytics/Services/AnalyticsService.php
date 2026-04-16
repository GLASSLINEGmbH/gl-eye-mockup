<?php

declare(strict_types=1);

namespace Src\Application\Analytics\Services;

use Src\Domain\Analytics\Contracts\AnalyticsContract;
use Src\Domain\Analytics\ValueObjects\DateRange;

final class AnalyticsService
{
    /**
     * @var array<string, AnalyticsContract>
     */
    private array $providers = [];

    /**
     * Register an analytics provider for a domain
     */
    public function registerProvider(string $domain, AnalyticsContract $provider): void
    {
        $this->providers[$domain] = $provider;
    }

    /**
     * Get overview metrics from all registered providers
     *
     * @return array<string, mixed>
     */
    public function getOverviewMetrics(DateRange $range, ?int $userId = null, ?int $workspaceId = null): array
    {
        $overview = [];

        foreach ($this->providers as $domain => $provider) {
            $overview[$domain] = [
                'kpiCards' => $provider->getKpiCards($range, $userId, $workspaceId),
            ];
        }

        return $overview;
    }

    /**
     * Get metrics for a specific domain
     *
     * @return array<string, mixed>
     */
    public function getDomainMetrics(string $domain, DateRange $range): array
    {
        if (! isset($this->providers[$domain])) {
            throw new \InvalidArgumentException("Analytics provider for domain '{$domain}' not found");
        }

        $provider = $this->providers[$domain];

        return [
            'kpiCards' => $provider->getKpiCards($range),
            'chartData' => $provider->getChartData($range),
            'tableData' => $provider->getTableData($range),
        ];
    }

    /**
     * Check if a provider is registered for a domain
     */
    public function hasProvider(string $domain): bool
    {
        return isset($this->providers[$domain]);
    }
}
