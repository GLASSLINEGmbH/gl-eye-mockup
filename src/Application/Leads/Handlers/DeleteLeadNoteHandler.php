<?php

declare(strict_types=1);

namespace Src\Application\Leads\Handlers;

use Illuminate\Database\Eloquent\ModelNotFoundException;
use Src\Application\Leads\Commands\DeleteLeadNoteCommand;
use Src\Domain\Leads\Entities\LeadNote;

final readonly class DeleteLeadNoteHandler
{
    public function handle(DeleteLeadNoteCommand $command): void
    {
        $note = LeadNote::where('id', $command->noteId)
            ->whereHas('lead', function ($query) use ($command) {
                $query->where('workspace_id', $command->workspaceId);
            })
            ->first();

        if (! $note) {
            throw new ModelNotFoundException('Note not found');
        }

        $lead = $note->lead;
        $note->delete();

        $lead->activities()->create([
            'user_id' => $command->userId,
            'type' => 'note_deleted',
            'activity_type' => 'note',
            'content' => 'Note deleted',
            'metadata' => [
                'note_id' => $command->noteId,
            ],
        ]);
    }
}
