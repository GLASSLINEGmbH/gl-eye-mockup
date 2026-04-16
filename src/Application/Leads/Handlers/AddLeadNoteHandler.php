<?php

declare(strict_types=1);

namespace Src\Application\Leads\Handlers;

use Src\Application\Leads\Commands\AddLeadNoteCommand;
use Src\Domain\Leads\Repositories\LeadsRepositoryInterface;

final readonly class AddLeadNoteHandler
{
    public function __construct(
        private LeadsRepositoryInterface $leadsRepository
    ) {}

    public function handle(AddLeadNoteCommand $command): \Src\Domain\Leads\Entities\LeadNote
    {
        $lead = $this->leadsRepository->findById($command->leadId);

        if (! $lead) {
            throw new \Illuminate\Database\Eloquent\ModelNotFoundException('Lead not found');
        }

        /** @var \Src\Domain\Leads\Entities\LeadNote $leadNote */
        $leadNote = $lead->notes()->create([
            'user_id' => $command->userId,
            'note' => $command->note,
        ]);

        // Log activity
        $lead->activities()->create([
            'user_id' => $command->userId,
            'type' => 'note_created',
            'activity_type' => 'note',
            'content' => 'Note added: '.substr($command->note, 0, 50).(strlen($command->note) > 50 ? '...' : ''),
            'metadata' => [
                'note_id' => $leadNote->id,
            ],
        ]);

        return $leadNote;

        if (! $lead->first_contacted_at) {
            $updates = ['first_contacted_at' => now()];

            if ($lead->status === \Src\Domain\Leads\Enums\LeadStatus::NEW) {
                $updates['status'] = \Src\Domain\Leads\Enums\LeadStatus::IN_PROGRESS;
            }

            $lead->update($updates);
        }

        return $lead;
    }
}
