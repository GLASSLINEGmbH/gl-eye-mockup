<?php

declare(strict_types=1);

namespace Src\Application\Leads\Handlers;

use Src\Application\Leads\Commands\UpdateLeadPriorityCommand;
use Src\Domain\Leads\Entities\Lead;
use Src\Domain\Leads\Enums\LeadPriority;
use Src\Domain\Leads\Repositories\LeadsRepositoryInterface;

final readonly class UpdateLeadPriorityHandler
{
    public function __construct(
        private LeadsRepositoryInterface $leadsRepository
    ) {}

    public function handle(UpdateLeadPriorityCommand $command): Lead
    {
        $lead = $this->leadsRepository->findById($command->leadId);

        if (! $lead) {
            throw new \Illuminate\Database\Eloquent\ModelNotFoundException('Lead not found');
        }

        $newPriority = $command->priority instanceof LeadPriority
            ? $command->priority
            : LeadPriority::from($command->priority);

        if ($lead->priority !== $newPriority) {
            $oldPriority = $lead->priority;
            $lead->priority = $newPriority;

            $this->leadsRepository->save($lead);

            // Log activity
            $lead->activities()->create([
                'user_id' => $command->userId,
                'type' => 'priority_change',
                'old_value' => $oldPriority->value,
                'new_value' => $newPriority->value,
                'content' => "Priority changed from {$oldPriority->label()} to {$newPriority->label()}",
            ]);
        }

        return $lead;
    }
}
