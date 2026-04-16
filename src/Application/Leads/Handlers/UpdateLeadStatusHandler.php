<?php

declare(strict_types=1);

namespace Src\Application\Leads\Handlers;

use Src\Application\Leads\Commands\UpdateLeadStatusCommand;
use Src\Domain\Leads\Entities\Lead;
use Src\Domain\Leads\Enums\LeadStatus;
use Src\Domain\Leads\Repositories\LeadsRepositoryInterface;

final readonly class UpdateLeadStatusHandler
{
    public function __construct(
        private LeadsRepositoryInterface $leadsRepository
    ) {}

    public function handle(UpdateLeadStatusCommand $command): Lead
    {
        $lead = $this->leadsRepository->findById($command->leadId);

        if (! $lead) {
            throw new \Illuminate\Database\Eloquent\ModelNotFoundException('Lead not found');
        }

        $newStatus = $command->status instanceof LeadStatus
            ? $command->status
            : LeadStatus::from($command->status);

        if ($lead->status !== $newStatus) {
            $oldStatus = $lead->status;
            $lead->status = $newStatus;

            // Should properly be domain logic: $lead->changeStatus($newStatus);
            // And trigger event inside or via repository
            $this->leadsRepository->save($lead);

            // Log activity
            $lead->activities()->create([
                'user_id' => $command->userId,
                'type' => 'status_change',
                'old_value' => $oldStatus->value,
                'new_value' => $newStatus->value,
                'content' => "Status changed from {$oldStatus->label()} to {$newStatus->label()}",
            ]);

            // Dispatch domain event if needed here or in LeadObserver
            // event(new LeadStatusUpdated($lead, $oldStatus));
        }

        return $lead;
    }
}
