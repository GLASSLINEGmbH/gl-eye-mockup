<?php

declare(strict_types=1);

namespace Src\Application\Leads\Handlers;

use Illuminate\Database\Eloquent\ModelNotFoundException;
use Src\Application\Leads\Data\LeadActivityData;
use Src\Application\Leads\Queries\ShowLeadQuery;
use Src\Domain\Leads\Repositories\LeadsRepositoryInterface;

final readonly class GetLeadActivitiesHandler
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

        return LeadActivityData::collect($lead->activities()->with('user')->orderByDesc('created_at')->get())->toArray();
    }
}
