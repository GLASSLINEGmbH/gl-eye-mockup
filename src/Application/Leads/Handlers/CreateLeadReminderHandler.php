<?php

declare(strict_types=1);

namespace Src\Application\Leads\Handlers;

use Illuminate\Database\Eloquent\ModelNotFoundException;
use Src\Application\Leads\Commands\CreateLeadReminderCommand;
use Src\Domain\Leads\Repositories\LeadsRepositoryInterface;

final readonly class CreateLeadReminderHandler
{
    public function __construct(
        private LeadsRepositoryInterface $leadsRepository
    ) {}

    public function handle(CreateLeadReminderCommand $command): void
    {
        $lead = $this->leadsRepository->findById($command->leadId);

        if (! $lead || $lead->workspace_id !== $command->workspaceId) {
            throw new ModelNotFoundException('Lead not found');
        }

        /** @var \Src\Domain\Leads\Entities\LeadReminder $reminder */
        $reminder = $lead->reminders()->create([
            'user_id' => $command->userId,
            'title' => $command->title,
            'note' => $command->note,
            'remind_at' => $command->remindAt,
            'notify_before_minutes' => $command->notifyBeforeMinutes,
            'is_completed' => false,
        ]);

        // Log activity
        $lead->activities()->create([
            'user_id' => $command->userId,
            'type' => 'reminder_created',
            'activity_type' => 'reminder',
            'content' => "Reminder set: {$command->title}",
            'metadata' => [
                'reminder_id' => $reminder->id,
                'remind_at' => $command->remindAt,
            ],
        ]);
    }
}
