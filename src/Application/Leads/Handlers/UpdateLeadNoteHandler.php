<?php

declare(strict_types=1);

namespace Src\Application\Leads\Handlers;

use Illuminate\Database\Eloquent\ModelNotFoundException;
use Src\Application\Leads\Commands\UpdateLeadNoteCommand;
use Src\Domain\Leads\Entities\LeadNote;

final readonly class UpdateLeadNoteHandler
{
    public function handle(UpdateLeadNoteCommand $command): void
    {
        $note = LeadNote::where('id', $command->noteId)
            ->whereHas('lead', function ($query) use ($command) {
                $query->where('workspace_id', $command->workspaceId);
            })
            ->first();

        if (! $note) {
            throw new ModelNotFoundException('Note not found');
        }

        $note->update([
            'note' => $command->note,
        ]);

        $note->lead->activities()->create([
            'user_id' => $command->userId,
            'type' => 'note_updated',
            'activity_type' => 'note',
            'content' => 'Note updated: '.substr($command->note, 0, 50).(strlen($command->note) > 50 ? '...' : ''),
            'metadata' => [
                'note_id' => $note->id,
            ],
        ]);
    }
}
