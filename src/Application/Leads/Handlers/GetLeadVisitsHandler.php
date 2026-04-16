<?php

declare(strict_types=1);

namespace Src\Application\Leads\Handlers;

use Illuminate\Database\Eloquent\ModelNotFoundException;
use Src\Application\Leads\Data\LeadVisitData;
use Src\Application\Leads\Queries\ShowLeadQuery;
use Src\Domain\Leads\Entities\LeadVisit;
use Src\Domain\Leads\Repositories\LeadsRepositoryInterface;

final readonly class GetLeadVisitsHandler
{
    public function __construct(
        private LeadsRepositoryInterface $leadsRepository
    ) {}

    public function handle(ShowLeadQuery $query): array
    {
        $lead = $this->leadsRepository->findById($query->leadId);

        if (! $lead || (! $query->showAllWorkspaces && $lead->workspace_id !== $query->workspaceId)) {
            throw new ModelNotFoundException('Lead not found');
        }

        // Fetch visits for the lead's sessions
        $visits = LeadVisit::with('session')
            ->whereIn('session_id', $lead->sessions()->select('id'))
            ->orderByDesc('started_at')
            ->limit(100)
            ->get()
            ->map(function ($visit) {
                $data = $visit->toArray();
                $data['session_guid'] = $visit->session?->session_guid;

                return $data;
            });

        return LeadVisitData::collect($visits)->toArray();
    }
}
