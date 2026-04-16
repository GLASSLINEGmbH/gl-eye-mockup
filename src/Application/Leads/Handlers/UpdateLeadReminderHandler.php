<?php

declare(strict_types=1);

namespace Src\Application\Leads\Handlers;

use Illuminate\Database\Eloquent\ModelNotFoundException;
use Src\Application\Leads\Commands\UpdateLeadReminderCommand;
use Src\Domain\Leads\Entities\LeadReminder;

final readonly class UpdateLeadReminderHandler
{
    public function handle(UpdateLeadReminderCommand $command): void
    {
        $reminder = LeadReminder::where('id', $command->reminderId)
            ->whereHas('lead', function ($query) use ($command) {
                $query->where('workspace_id', $command->workspaceId);
            })
            ->first();

        if (! $reminder) {
            throw new ModelNotFoundException('Reminder not found');
        }

        $reminder->update([
            'title' => $command->title,
            'note' => $command->note,
            'remind_at' => $command->remindAt,
            'notify_before_minutes' => $command->notifyBeforeMinutes,
            'is_completed' => $command->isCompleted,
        ]);

        $reminder->lead->activities()->create([
            'user_id' => $command->userId,
            'type' => 'reminder_updated',
            'activity_type' => 'reminder',
            'content' => "Reminder updated: {$command->title}",
            'metadata' => [
                'reminder_id' => $reminder->id,
                'remind_at' => $command->remindAt,
            ],
        ]);
    }
}
