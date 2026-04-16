<?php

declare(strict_types=1);

namespace Src\Application\Leads\Handlers;

use Illuminate\Database\Eloquent\ModelNotFoundException;
use Src\Application\Leads\Commands\DeleteLeadReminderCommand;
use Src\Domain\Leads\Entities\LeadReminder;

final readonly class DeleteLeadReminderHandler
{
    public function handle(DeleteLeadReminderCommand $command): void
    {
        $reminder = LeadReminder::where('id', $command->reminderId)
            ->whereHas('lead', function ($query) use ($command) {
                $query->where('workspace_id', $command->workspaceId);
            })
            ->first();

        if (! $reminder) {
            throw new ModelNotFoundException('Reminder not found');
        }

        $lead = $reminder->lead;
        $reminder->delete();

        $lead->activities()->create([
            'user_id' => $command->userId,
            'type' => 'reminder_deleted',
            'activity_type' => 'reminder',
            'content' => 'Reminder deleted',
            'metadata' => [
                'reminder_id' => $command->reminderId,
            ],
        ]);
    }
}
