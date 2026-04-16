<?php

declare(strict_types=1);

namespace Src\Domain\Calendar\Policies;

use Src\Domain\Calendar\Entities\CalendarEvent;
use Src\Domain\Users\Entities\User;

class CalendarEventPolicy
{
    /**
     * Determine whether the user can view any calendar events.
     * All authenticated users can access the calendar index.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the calendar event.
     * User can view if: creator, participant, or admin.
     */
    public function view(User $user, CalendarEvent $event): bool
    {
        // Admin/Super Admin sees all
        if ($user->hasAnyRole(['Admin', 'Super Admin'])) {
            return true;
        }

        // Creator sees own events
        if ($event->created_by === $user->id) {
            return true;
        }

        // Check if user is a participant
        return $event->userParticipants()
            ->where('participant_id', $user->id)
            ->exists();
    }

    /**
     * Determine whether the user can create calendar events.
     * All authenticated users can create events.
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can update the calendar event.
     * Only creator or admin can edit.
     */
    public function update(User $user, CalendarEvent $event): bool
    {
        // Admin/Super Admin can edit all
        if ($user->hasAnyRole(['Admin', 'Super Admin'])) {
            return true;
        }

        // Only creator can edit
        return $event->created_by === $user->id;
    }

    /**
     * Determine whether the user can delete the calendar event.
     * Only creator or admin can delete.
     */
    public function delete(User $user, CalendarEvent $event): bool
    {
        // Admin/Super Admin can delete all
        if ($user->hasAnyRole(['Admin', 'Super Admin'])) {
            return true;
        }

        // Only creator can delete
        return $event->created_by === $user->id;
    }
}
