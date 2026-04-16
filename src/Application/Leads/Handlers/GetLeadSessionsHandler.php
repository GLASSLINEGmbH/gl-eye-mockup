<?php

declare(strict_types=1);

namespace Src\Application\Leads\Handlers;

use Illuminate\Database\Eloquent\ModelNotFoundException;
use Src\Application\Leads\Data\LeadSessionData;
use Src\Application\Leads\Queries\ShowLeadQuery;
use Src\Domain\Leads\Repositories\LeadsRepositoryInterface;

final readonly class GetLeadSessionsHandler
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

        return LeadSessionData::collect($lead->sessions()->orderByDesc('started_at')->get())->toArray();
    }
}
