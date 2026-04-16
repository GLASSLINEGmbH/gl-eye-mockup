<?php

declare(strict_types=1);

namespace Src\Application\Leads\Handlers;

use Illuminate\Database\Eloquent\ModelNotFoundException;
use Src\Application\Leads\Data\LeadMetricsData;
use Src\Application\Leads\Queries\ShowLeadQuery;
use Src\Domain\Leads\Entities\LeadVisit;
use Src\Domain\Leads\Repositories\LeadsRepositoryInterface;

final readonly class GetLeadMetricsHandler
{
    public function __construct(
        private LeadsRepositoryInterface $leadsRepository
    ) {}

    public function handle(ShowLeadQuery $query): LeadMetricsData
    {
        $lead = $this->leadsRepository->findById($query->leadId);

        if (! $lead || (! $query->showAllWorkspaces && $lead->workspace_id !== $query->workspaceId)) {
            throw new ModelNotFoundException('Lead not found');
        }

        $totalSessions = $lead->sessions()->count();
        $totalVisits = LeadVisit::whereIn('session_id', $lead->sessions()->select('id'))->count();
        $totalDuration = $lead->sessions()->sum('duration_seconds');

        $hours = floor($totalDuration / 3600);
        $minutes = floor(($totalDuration / 60) % 60);
        $seconds = $totalDuration % 60;

        if ($hours > 0) {
            $formatted = sprintf('%dh %dm %ds', $hours, $minutes, $seconds);
        } elseif ($minutes > 0) {
            $formatted = sprintf('%dm %ds', $minutes, $seconds);
        } else {
            $formatted = sprintf('%ds', $seconds);
        }

        return new LeadMetricsData(
            totalSessions: $totalSessions,
            totalVisits: $totalVisits,
            totalDurationFormatted: $formatted
        );
    }
}
