<?php

declare(strict_types=1);

namespace Src\Application\Leads\Handlers;

use Illuminate\Database\Eloquent\ModelNotFoundException;
use Src\Application\Leads\Data\LeadData;
use Src\Application\Leads\Queries\ShowLeadQuery;
use Src\Domain\Leads\Repositories\LeadsRepositoryInterface;

final readonly class ShowLeadHandler
{
    public function __construct(
        private LeadsRepositoryInterface $leadsRepository
    ) {}

    public function handle(ShowLeadQuery $query): LeadData
    {
        $lead = $this->leadsRepository->findById($query->leadId);

        if (! $lead || (! $query->showAllWorkspaces && $lead->workspace_id !== $query->workspaceId)) {
            throw new ModelNotFoundException('Lead not found');
        }

        // Ideally we use a mapper or standard Spatie Data from method
        // Assuming LeadData has a static from method or we map manually if model -> DTO mapping is complex
        // For now, let's use Spatie Data's built-in from mechanism if available, or just pass model if compatible
        // But LeadData constructor takes specific fields. Spatie Data usually handles this with ->from($lead)

        $lead = $this->leadsRepository->findById($query->leadId);

        if (! $lead || (! $query->showAllWorkspaces && $lead->workspace_id !== $query->workspaceId)) {
            throw new ModelNotFoundException('Lead not found');
        }

        $lead->load([
            'company',
            'leadSource',
            'assignedTo',
            'notes.user',
            'reminders.user',
            'files.user',
            'interaction',
            'assignedUsers',
        ]);

        return LeadData::fromModel($lead);
    }
}
