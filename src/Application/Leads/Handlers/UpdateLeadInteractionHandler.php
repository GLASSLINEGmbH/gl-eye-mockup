<?php

declare(strict_types=1);

namespace Src\Application\Leads\Handlers;

use Illuminate\Database\Eloquent\ModelNotFoundException;
use Src\Application\Leads\Commands\UpdateLeadInteractionCommand;
use Src\Domain\Leads\Repositories\LeadsRepositoryInterface;

final readonly class UpdateLeadInteractionHandler
{
    public function __construct(
        private LeadsRepositoryInterface $leadsRepository
    ) {}

    public function handle(UpdateLeadInteractionCommand $command): void
    {
        $lead = $this->leadsRepository->findById($command->leadId);

        if (! $lead || $lead->workspace_id !== $command->workspaceId) {
            throw new ModelNotFoundException('Lead not found');
        }

        $interaction = $lead->interaction()->updateOrCreate(
            ['lead_id' => $lead->id],
            [
                'called' => $command->called,
                'emailed' => $command->emailed,
                'last_called_at' => $command->called ? now() : $lead->interaction?->last_called_at,
                'last_emailed_at' => $command->emailed ? now() : $lead->interaction?->last_emailed_at,
            ]
        );

        if (($command->called || $command->emailed) && ! $lead->first_contacted_at) {
            $updates = ['first_contacted_at' => now()];

            if ($lead->status === \Src\Domain\Leads\Enums\LeadStatus::NEW) {
                $updates['status'] = \Src\Domain\Leads\Enums\LeadStatus::IN_PROGRESS;
            }

            $lead->update($updates);
        }
        if ($command->called && ! $lead->interaction?->called) {
            $lead->activities()->create([
                'type' => 'interaction',
                'activity_type' => 'call',
                'content' => 'Called lead',
                'user_id' => auth()->id(),
            ]);
        }

        if ($command->emailed && ! $lead->interaction?->emailed) {
            $lead->activities()->create([
                'type' => 'interaction',
                'activity_type' => 'email',
                'content' => 'Emailed lead',
                'user_id' => auth()->id(),
            ]);
        }
    }
}
