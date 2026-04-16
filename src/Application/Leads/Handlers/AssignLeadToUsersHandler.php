<?php

declare(strict_types=1);

namespace Src\Application\Leads\Handlers;

use Src\Application\Leads\Commands\AssignLeadToUsersCommand;
use Src\Domain\Leads\Entities\Lead;
use Src\Domain\Leads\Repositories\LeadsRepositoryInterface;
use Src\Domain\Users\Entities\User;

final readonly class AssignLeadToUsersHandler
{
    public function __construct(
        private LeadsRepositoryInterface $leadsRepository
    ) {}

    public function handle(AssignLeadToUsersCommand $command): Lead
    {
        $lead = $this->leadsRepository->findById($command->leadId);

        if (! $lead) {
            throw new \Illuminate\Database\Eloquent\ModelNotFoundException('Lead not found');
        }

        // Currently leads table supports single user assignment via assigned_to_user_id
        // But we also created 'lead_user' pivot table for multi assignment.
        // For now, let's assume the primary assignment is updating 'assigned_to_user_id' with the first user.
        // And we'll verify if we want to use the pivot too.
        // The migration has both.

        // Primary user is the first one
        $primaryUserId = $command->userIds[0] ?? null;

        // Sync pivot
        $lead->assignedUsers()->sync($command->userIds);

        // Check if users allow lead assignment (Must be Sales Representative)
        $invalidUsers = User::whereIn('id', $command->userIds)
            ->whereDoesntHave('roles', fn ($q) => $q->where('name', 'Sales Representative'))
            ->pluck('name')
            ->toArray();

        if (! empty($invalidUsers)) {
            throw new \InvalidArgumentException('Cannot assign leads to users without access: '.implode(', ', $invalidUsers));
        }

        if ($primaryUserId) {
            $user = User::findOrFail($primaryUserId);
            // assignTo also sets the single column for backward compatibility
            $lead->assignTo($user);

            // Log activity
            $names = User::whereIn('id', $command->userIds)->pluck('name')->implode(', ');

            $lead->activities()->create([
                'user_id' => $command->assignedByUserId, // Can be null for system
                'type' => $command->assignedByUserId ? 'assignment' : 'system',
                'new_value' => json_encode($command->userIds),
                'content' => $command->assignedByUserId
                    ? "Assigned to {$names}"
                    : "Auto-assigned to {$names}",
            ]);
        } else {
            // Unassign all
            $lead->assigned_to_user_id = null;
            $lead->save();

            $lead->activities()->create([
                'user_id' => $command->assignedByUserId,
                'type' => 'assignment',
                'content' => 'Unassigned from all users',
            ]);
        }

        return $lead;
    }
}
