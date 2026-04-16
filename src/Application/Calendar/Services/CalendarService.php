<?php

declare(strict_types=1);

namespace Src\Application\Calendar\Services;

use Illuminate\Support\Collection;
use Src\Domain\Calendar\Entities\CalendarEvent;
use Src\Domain\Calendar\Enums\EventSource;
use Src\Domain\Calendar\Enums\EventStatus;
use Src\Domain\Calendar\Enums\EventType;
use Src\Domain\Calendar\Enums\ParticipantRole;
use Src\Domain\Calendar\Enums\ParticipantStatus;
use Src\Domain\Calendar\Enums\RecurrencePattern;
use Src\Domain\Calendar\Repositories\CalendarEventRepositoryInterface;
use Src\Domain\Customers\Entities\Customer;
use Src\Domain\Leads\Entities\Lead;
use Src\Domain\Maps\Entities\MapVisit;
use Src\Domain\Users\Entities\User;

class CalendarService
{
    public function __construct(
        private CalendarEventRepositoryInterface $repository
    ) {}

    /**
     * Get events for calendar view within a date range.
     */
    public function getEventsForUser(User $user, string $startDate, string $endDate): Collection
    {
        return $this->repository->getInDateRange($user, $startDate, $endDate);
    }

    /**
     * Get upcoming events for user.
     */
    public function getUpcomingEvents(User $user, int $limit = 10): Collection
    {
        return $this->repository->getUpcoming($user, $limit);
    }

    /**
     * Create a manual calendar event.
     */
    public function createEvent(array $data, User $creator): CalendarEvent
    {
        $event = new CalendarEvent([
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'location' => $data['location'] ?? null,
            'starts_at' => $data['starts_at'],
            'ends_at' => $data['ends_at'],
            'all_day' => $data['all_day'] ?? false,
            'color' => $data['color'] ?? null,
            'status' => $data['status'] ?? EventStatus::Pending,
            'event_type' => $data['event_type'] ?? EventType::Other,
            'custom_type_label' => $data['custom_type_label'] ?? null,
            'source_type' => EventSource::Manual,
            'recurrence_pattern' => $data['recurrence_pattern'] ?? RecurrencePattern::None,
            'recurrence_end_date' => $data['recurrence_end_date'] ?? null,
            'created_by' => $creator->id,
            'workspace_id' => $creator->getActiveWorkspaceId(),
        ]);

        $this->repository->save($event);

        // Add creator as organizer
        $event->addUserParticipant($creator, ParticipantRole::Organizer->value, ParticipantStatus::Accepted->value);

        // Add additional participants
        if (isset($data['user_ids'])) {
            $this->syncUserParticipants($event, $data['user_ids']);
        }

        if (isset($data['customer_ids'])) {
            $this->syncCustomerParticipants($event, $data['customer_ids']);
        }

        if (isset($data['lead_ids'])) {
            $this->syncLeadParticipants($event, $data['lead_ids']);
        }

        return $event->fresh(['participants', 'creator']);
    }

    /**
     * Create a calendar event from a MapVisit (auto-creation).
     */
    public function createFromVisit(MapVisit $visit): CalendarEvent
    {
        // Check if event already exists for this visit
        $existingEvent = $this->repository->findBySource(EventSource::VisitAuto->value, $visit->id);
        if ($existingEvent) {
            return $existingEvent;
        }

        // Get visitable name (Customer or Lead) - use name only to avoid duplication from display_name format
        $visitable = $visit->visitable;
        $visitableName = $visitable?->name ?? $visitable?->company ?? 'Unknown';
        $isCustomer = $visit->isCustomerVisit();

        $event = new CalendarEvent([
            'title' => 'Visit: '.$visitableName,
            'description' => $visit->protocol ?? null,
            'location' => null, // Could extract from visitable address
            'starts_at' => $visit->visited_at,
            'ends_at' => $visit->visited_until ?? $visit->visited_at->copy()->addHour(),
            'all_day' => false,
            'status' => EventStatus::Confirmed,
            'event_type' => EventType::Visit,
            'source_type' => EventSource::VisitAuto,
            'source_id' => $visit->id,
            'recurrence_pattern' => RecurrencePattern::None,
            'created_by' => $visit->user_id,
            'workspace_id' => $visitable?->workspace_id ?? 1,
        ]);

        $this->repository->save($event);

        // Add visit user as organizer
        if ($visit->user_id) {
            $user = User::find($visit->user_id);
            if ($user) {
                $event->addUserParticipant($user, ParticipantRole::Organizer->value, ParticipantStatus::Accepted->value);
            }
        }

        // Add visit participants as event attendees
        foreach ($visit->participants as $participant) {
            $event->addUserParticipant($participant, ParticipantRole::Other->value, ParticipantStatus::Accepted->value);
        }

        // Add the visitable (Customer/Lead) as participant
        if ($visitable) {
            if ($isCustomer) {
                $event->addCustomerParticipant($visitable, ParticipantStatus::Accepted->value);
            } else {
                $event->addLeadParticipant($visitable, ParticipantStatus::Accepted->value);
            }
        }

        return $event->fresh(['participants', 'creator']);
    }

    /**
     * Update an existing calendar event.
     */
    public function updateEvent(CalendarEvent $event, array $data): CalendarEvent
    {
        $event->fill([
            'title' => $data['title'] ?? $event->title,
            'description' => $data['description'] ?? $event->description,
            'location' => $data['location'] ?? $event->location,
            'starts_at' => $data['starts_at'] ?? $event->starts_at,
            'ends_at' => $data['ends_at'] ?? $event->ends_at,
            'all_day' => $data['all_day'] ?? $event->all_day,
            'color' => $data['color'] ?? $event->color,
            'status' => $data['status'] ?? $event->status,
            'event_type' => $data['event_type'] ?? $event->event_type,
            'custom_type_label' => $data['custom_type_label'] ?? $event->custom_type_label,
            'recurrence_pattern' => $data['recurrence_pattern'] ?? $event->recurrence_pattern,
            'recurrence_end_date' => $data['recurrence_end_date'] ?? $event->recurrence_end_date,
        ]);

        $this->repository->save($event);

        // Sync participants if provided
        if (isset($data['user_ids'])) {
            $this->syncUserParticipants($event, $data['user_ids']);
        }

        if (isset($data['customer_ids'])) {
            $this->syncCustomerParticipants($event, $data['customer_ids']);
        }

        if (isset($data['lead_ids'])) {
            $this->syncLeadParticipants($event, $data['lead_ids']);
        }

        return $event->fresh(['participants', 'creator']);
    }

    /**
     * Delete a calendar event.
     */
    public function deleteEvent(CalendarEvent $event): void
    {
        $this->repository->delete($event);
    }

    /**
     * Get events for Gantt view with user data.
     */
    public function getEventsForGantt(User $user, string $startDate, string $endDate): Collection
    {
        return $this->repository->getForGantt($user, $startDate, $endDate);
    }

    /**
     * Extract unique users from events (creators + user participants).
     * Returns only users who have events in the range.
     *
     * @return array<int, array{id: int, name: string, avatar: string|null}>
     */
    public function extractGanttUsers(Collection $events): array
    {
        $users = [];

        foreach ($events as $event) {
            // Add creator
            if ($event->creator) {
                $users[$event->creator->id] = [
                    'id' => $event->creator->id,
                    'name' => trim($event->creator->name.' '.$event->creator->last_name),
                    'avatar' => $event->creator->avatar,
                ];
            }

            // Add user participants
            foreach ($event->userParticipants as $participant) {
                if ($participant->participant) {
                    $users[$participant->participant->id] = [
                        'id' => $participant->participant->id,
                        'name' => trim($participant->participant->name.' '.$participant->participant->last_name),
                        'avatar' => $participant->participant->avatar,
                    ];
                }
            }
        }

        // Sort by name and return as indexed array
        usort($users, fn ($a, $b) => strcmp($a['name'], $b['name']));

        return array_values($users);
    }

    /**
     * Group events by user ID for Gantt view.
     * Returns [user_id => [event_ids]].
     *
     * @return array<int, array<int>>
     */
    public function groupEventsByUser(Collection $events): array
    {
        $eventsByUser = [];

        foreach ($events as $event) {
            // Add to creator's row
            $creatorId = $event->created_by;
            if (! isset($eventsByUser[$creatorId])) {
                $eventsByUser[$creatorId] = [];
            }
            if (! in_array($event->id, $eventsByUser[$creatorId])) {
                $eventsByUser[$creatorId][] = $event->id;
            }

            // Add to each user participant's row
            foreach ($event->userParticipants as $participant) {
                $userId = $participant->participant_id;
                if (! isset($eventsByUser[$userId])) {
                    $eventsByUser[$userId] = [];
                }
                if (! in_array($event->id, $eventsByUser[$userId])) {
                    $eventsByUser[$userId][] = $event->id;
                }
            }
        }

        return $eventsByUser;
    }

    /**
     * Sync event from visit changes (bidirectional sync).
     */
    public function syncFromVisit(MapVisit $visit): void
    {
        $event = $this->repository->findBySource(EventSource::VisitAuto->value, $visit->id);

        if (! $event) {
            return;
        }

        $visitable = $visit->visitable;
        // Use name only (not display_name) to avoid duplication - consistent with createFromVisit
        $visitableName = $visitable?->name ?? $visitable?->company ?? 'Unknown';

        $event->fill([
            'title' => 'Visit: '.$visitableName,
            'description' => $visit->protocol ?? $event->description,
            'starts_at' => $visit->visited_at,
            'ends_at' => $visit->visited_until ?? $visit->visited_at->copy()->addHour(),
        ]);

        $this->repository->save($event);
    }

    // -------------------------------------------------------------------------
    // Private Helper Methods
    // -------------------------------------------------------------------------

    private function syncUserParticipants(CalendarEvent $event, array $userIds): void
    {
        // Get ALL existing user participant IDs (including organizer) for the "add" check
        $allExistingIds = $event->userParticipants()
            ->pluck('participant_id')
            ->toArray();

        // Get existing non-organizer participants for removal check
        $nonOrganizerIds = $event->userParticipants()
            ->where('role', '!=', ParticipantRole::Organizer->value)
            ->pluck('participant_id')
            ->toArray();

        // Remove non-organizer participants not in new list
        $toRemove = array_diff($nonOrganizerIds, $userIds);
        if (! empty($toRemove)) {
            $event->userParticipants()
                ->whereIn('participant_id', $toRemove)
                ->where('role', '!=', ParticipantRole::Organizer->value)
                ->delete();
        }

        // Add new participants (excluding those already in the event, including organizer)
        $toAdd = array_diff($userIds, $allExistingIds);
        foreach ($toAdd as $userId) {
            $user = User::find($userId);
            if ($user) {
                $event->addUserParticipant($user, ParticipantRole::Other->value);
            }
        }
    }

    private function syncCustomerParticipants(CalendarEvent $event, array $customerIds): void
    {
        $existingIds = $event->customerParticipants()->pluck('participant_id')->toArray();

        // Remove
        $toRemove = array_diff($existingIds, $customerIds);
        if (! empty($toRemove)) {
            $event->customerParticipants()->whereIn('participant_id', $toRemove)->delete();
        }

        // Add
        $toAdd = array_diff($customerIds, $existingIds);
        foreach ($toAdd as $customerId) {
            $customer = Customer::find($customerId);
            if ($customer) {
                $event->addCustomerParticipant($customer);
            }
        }
    }

    private function syncLeadParticipants(CalendarEvent $event, array $leadIds): void
    {
        $existingIds = $event->leadParticipants()->pluck('participant_id')->toArray();

        // Remove
        $toRemove = array_diff($existingIds, $leadIds);
        if (! empty($toRemove)) {
            $event->leadParticipants()->whereIn('participant_id', $toRemove)->delete();
        }

        // Add
        $toAdd = array_diff($leadIds, $existingIds);
        foreach ($toAdd as $leadId) {
            $lead = Lead::find($leadId);
            if ($lead) {
                $event->addLeadParticipant($lead);
            }
        }
    }
}
