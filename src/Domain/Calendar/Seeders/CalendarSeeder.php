<?php

declare(strict_types=1);

namespace Src\Domain\Calendar\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Src\Domain\Calendar\Entities\CalendarEvent;
use Src\Domain\Calendar\Enums\EventSource;
use Src\Domain\Calendar\Enums\EventStatus;
use Src\Domain\Calendar\Enums\EventType;
use Src\Domain\Calendar\Enums\ParticipantRole;
use Src\Domain\Calendar\Enums\RecurrencePattern;
use Src\Domain\Customers\Entities\Customer;
use Src\Domain\Leads\Entities\Lead;
use Src\Domain\Users\Entities\User;
use Src\Domain\Users\Enums\UserStatus;
use Src\Domain\Workspace\Entities\Workspace;

class CalendarSeeder extends Seeder
{
    /**
     * Track used time slots per user per day to avoid overlaps.
     * Format: [user_id => [date_string => [[start_hour, end_hour], ...]]]
     *
     * @var array<int, array<string, array<int, array{int, int}>>>
     */
    private array $usedSlots = [];

    public function run(): void
    {
        $this->command->info('Seeding Calendar events...');

        $workspace = Workspace::where('is_active', true)->first();

        if (! $workspace) {
            $this->command->warn('⚠ Calendar: No active workspace found. Skipping calendar seeding.');

            return;
        }

        // Get active users (limit to 5 for test data distribution)
        $users = User::where('status', UserStatus::Active)->take(5)->get();

        if ($users->isEmpty()) {
            $this->command->warn('⚠ Calendar: No active users found. Skipping calendar seeding.');

            return;
        }

        // Get some customers and leads for participant testing
        $customers = Customer::inRandomOrder()->take(10)->get();
        $leads = Lead::inRandomOrder()->take(10)->get();

        $this->command->info("  Creating events for {$users->count()} users in workspace: {$workspace->name}");

        $eventCount = 0;

        // Create events for each user with non-overlapping time slots
        foreach ($users as $userIndex => $user) {
            // Create a varied schedule for each user
            $eventCount += $this->createUserSchedule(
                $user,
                $workspace,
                $users,
                $customers,
                $leads,
                $userIndex
            );
        }

        // Create multi-day events (these can overlap as they span days)
        $eventCount += $this->createMultiDayEvents($users->skip(1)->first() ?? $users->first(), $workspace);

        // Create all-day events
        $eventCount += $this->createAllDayEvents($users, $workspace);

        $this->command->info("✓ Calendar: Created {$eventCount} calendar events");
    }

    /**
     * Create a complete schedule for a user with non-overlapping events.
     */
    private function createUserSchedule(
        User $user,
        Workspace $workspace,
        $users,
        $customers,
        $leads,
        int $userIndex
    ): int {
        $count = 0;
        $today = Carbon::today();

        // ================================================================
        // Past Events (last 2 weeks) - 2-3 events per user
        // ================================================================

        // Past completed visit
        $pastDate1 = $today->copy()->subDays(10 + $userIndex);
        if ($slot = $this->findAvailableSlot($user->id, $pastDate1, 2)) {
            CalendarEvent::create([
                'title' => 'Kundenbesuch - '.($customers->isNotEmpty() ? $customers->random()->name : 'Musterkunde'),
                'description' => 'Produktpräsentation und Beratung',
                'location' => 'Beim Kunden vor Ort',
                'starts_at' => $pastDate1->copy()->setTime($slot[0], 0),
                'ends_at' => $pastDate1->copy()->setTime($slot[1], 0),
                'all_day' => false,
                'status' => EventStatus::Confirmed,
                'event_type' => EventType::Visit,
                'source_type' => EventSource::Manual,
                'recurrence_pattern' => RecurrencePattern::None,
                'created_by' => $user->id,
                'workspace_id' => $workspace->id,
            ]);
            $count++;
        }

        // Past team meeting
        $pastDate2 = $today->copy()->subDays(5 + $userIndex);
        if ($slot = $this->findAvailableSlot($user->id, $pastDate2, 1.5)) {
            CalendarEvent::create([
                'title' => 'Team-Meeting',
                'description' => 'Wöchentliches Vertriebsmeeting',
                'location' => 'Konferenzraum A',
                'starts_at' => $pastDate2->copy()->setTime($slot[0], 0),
                'ends_at' => $pastDate2->copy()->setTime($slot[1], 30),
                'all_day' => false,
                'status' => EventStatus::Confirmed,
                'event_type' => EventType::Meeting,
                'source_type' => EventSource::Manual,
                'recurrence_pattern' => RecurrencePattern::None,
                'created_by' => $user->id,
                'workspace_id' => $workspace->id,
            ]);
            $count++;
        }

        // ================================================================
        // Current Week Events - varied per user
        // ================================================================

        // Today - one event per user at different times based on index
        $todaySlotStart = 8 + ($userIndex * 2); // 8:00, 10:00, 12:00, 14:00, 16:00
        if ($todaySlotStart <= 16) {
            $this->markSlotUsed($user->id, $today, $todaySlotStart, $todaySlotStart + 1);
            $event = CalendarEvent::create([
                'title' => ['Projektbesprechung', 'Kundengespräch', 'Planung', 'Review', 'Abstimmung'][$userIndex % 5],
                'description' => 'Aktueller Stand und nächste Schritte',
                'location' => 'Online (Teams)',
                'starts_at' => $today->copy()->setTime($todaySlotStart, 0),
                'ends_at' => $today->copy()->setTime($todaySlotStart + 1, 0),
                'all_day' => false,
                'status' => EventStatus::Confirmed,
                'event_type' => EventType::Meeting,
                'source_type' => EventSource::Manual,
                'recurrence_pattern' => RecurrencePattern::None,
                'created_by' => $user->id,
                'workspace_id' => $workspace->id,
            ]);

            // Add other users as participants for first user's meeting
            if ($userIndex === 0) {
                foreach ($users->where('id', '!=', $user->id)->take(2) as $participant) {
                    $event->addUserParticipant($participant, ParticipantRole::Other->value, 'accepted');
                }
            }
            $count++;
        }

        // Tomorrow - call
        $tomorrow = $today->copy()->addDay();
        if ($slot = $this->findAvailableSlot($user->id, $tomorrow, 0.5)) {
            CalendarEvent::create([
                'title' => 'Telefonat mit Interessent',
                'description' => 'Erstgespräch - Anforderungsanalyse',
                'starts_at' => $tomorrow->copy()->setTime($slot[0], 30),
                'ends_at' => $tomorrow->copy()->setTime($slot[1], 0),
                'all_day' => false,
                'status' => EventStatus::Pending,
                'event_type' => EventType::Call,
                'source_type' => EventSource::Manual,
                'recurrence_pattern' => RecurrencePattern::None,
                'created_by' => $user->id,
                'workspace_id' => $workspace->id,
            ]);
            $count++;
        }

        // Day after tomorrow - visit with lead
        $dayAfter = $today->copy()->addDays(2);
        if ($leads->isNotEmpty() && ($slot = $this->findAvailableSlot($user->id, $dayAfter, 2.5))) {
            $lead = $leads->skip($userIndex % $leads->count())->first() ?? $leads->first();
            $visitEvent = CalendarEvent::create([
                'title' => 'Besuch bei '.($lead->contact_name ?? 'Interessent'),
                'description' => 'Vor-Ort-Termin zur Bedarfsanalyse',
                'location' => $lead->address ?? 'Wird noch bekannt gegeben',
                'starts_at' => $dayAfter->copy()->setTime($slot[0], 30),
                'ends_at' => $dayAfter->copy()->setTime($slot[1], 0),
                'all_day' => false,
                'status' => EventStatus::Confirmed,
                'event_type' => EventType::Visit,
                'source_type' => EventSource::Manual,
                'recurrence_pattern' => RecurrencePattern::None,
                'created_by' => $user->id,
                'workspace_id' => $workspace->id,
            ]);
            $visitEvent->addLeadParticipant($lead);
            $count++;
        }

        // ================================================================
        // Future Events (next 2 weeks) - 3-4 events per user
        // ================================================================

        // Future visits - spread across different days
        $visitDays = [3 + $userIndex, 6 + $userIndex, 9 + $userIndex];
        foreach ($visitDays as $dayOffset) {
            $visitDate = $today->copy()->addDays($dayOffset);
            if ($slot = $this->findAvailableSlot($user->id, $visitDate, 2)) {
                $customer = $customers->isNotEmpty()
                    ? $customers->skip($dayOffset % $customers->count())->first()
                    : null;

                $event = CalendarEvent::create([
                    'title' => 'Kundenbesuch'.($customer ? ' - '.$customer->name : ''),
                    'description' => 'Beratungstermin',
                    'location' => $customer->address ?? 'Beim Kunden',
                    'starts_at' => $visitDate->copy()->setTime($slot[0], 0),
                    'ends_at' => $visitDate->copy()->setTime($slot[1], 0),
                    'all_day' => false,
                    'status' => $dayOffset % 2 === 0 ? EventStatus::Confirmed : EventStatus::Pending,
                    'event_type' => EventType::Visit,
                    'source_type' => EventSource::Manual,
                    'recurrence_pattern' => RecurrencePattern::None,
                    'created_by' => $user->id,
                    'workspace_id' => $workspace->id,
                ]);

                if ($customer) {
                    $event->addCustomerParticipant($customer);
                }
                $count++;
            }
        }

        // Future meeting
        $meetingDate = $today->copy()->addDays(5 + $userIndex);
        if ($slot = $this->findAvailableSlot($user->id, $meetingDate, 2)) {
            $titles = ['Strategiemeeting', 'Produktschulung', 'Quartalsplanung'];
            $locations = ['Konferenzraum A', 'Konferenzraum B', 'Online'];

            $event = CalendarEvent::create([
                'title' => $titles[$userIndex % 3],
                'description' => 'Internes Meeting',
                'location' => $locations[$userIndex % 3],
                'starts_at' => $meetingDate->copy()->setTime($slot[0], 0),
                'ends_at' => $meetingDate->copy()->setTime($slot[1], 0),
                'all_day' => false,
                'status' => EventStatus::Pending,
                'event_type' => EventType::Meeting,
                'source_type' => EventSource::Manual,
                'recurrence_pattern' => RecurrencePattern::None,
                'created_by' => $user->id,
                'workspace_id' => $workspace->id,
            ]);

            // Add random participants
            $otherUsers = $users->where('id', '!=', $user->id);
            if ($otherUsers->count() > 0) {
                foreach ($otherUsers->take(min(2, $otherUsers->count())) as $participant) {
                    $event->addUserParticipant($participant, ParticipantRole::Other->value, 'pending');
                }
            }
            $count++;
        }

        // Future calls
        $callDays = [4 + $userIndex, 7 + $userIndex];
        $callTitles = ['Follow-up Anruf', 'Rückruf Kunde', 'Angebotsabstimmung'];
        foreach ($callDays as $i => $dayOffset) {
            $callDate = $today->copy()->addDays($dayOffset);
            if ($slot = $this->findAvailableSlot($user->id, $callDate, 0.5)) {
                CalendarEvent::create([
                    'title' => $callTitles[$i % 3],
                    'starts_at' => $callDate->copy()->setTime($slot[0], 0),
                    'ends_at' => $callDate->copy()->setTime($slot[0], 30),
                    'all_day' => false,
                    'status' => EventStatus::Pending,
                    'event_type' => EventType::Call,
                    'source_type' => EventSource::Manual,
                    'recurrence_pattern' => RecurrencePattern::None,
                    'created_by' => $user->id,
                    'workspace_id' => $workspace->id,
                ]);
                $count++;
            }
        }

        // Cancelled event (only for first 2 users)
        if ($userIndex < 2) {
            $cancelDate = $today->copy()->addDays(8 + $userIndex);
            if ($slot = $this->findAvailableSlot($user->id, $cancelDate, 1)) {
                CalendarEvent::create([
                    'title' => 'Abgesagter Termin',
                    'description' => 'Vom Kunden abgesagt',
                    'starts_at' => $cancelDate->copy()->setTime($slot[0], 0),
                    'ends_at' => $cancelDate->copy()->setTime($slot[1], 0),
                    'all_day' => false,
                    'status' => EventStatus::Cancelled,
                    'event_type' => EventType::Visit,
                    'source_type' => EventSource::Manual,
                    'recurrence_pattern' => RecurrencePattern::None,
                    'created_by' => $user->id,
                    'workspace_id' => $workspace->id,
                ]);
                $count++;
            }
        }

        // Recurring events (only for first 2 users)
        if ($userIndex < 2) {
            $count += $this->createRecurringEvents($user, $workspace, $userIndex);
        }

        return $count;
    }

    /**
     * Find an available time slot for a user on a given day.
     *
     * @return array{int, int}|null [startHour, endHour] or null if no slot available
     */
    private function findAvailableSlot(int $userId, Carbon $date, float $durationHours): ?array
    {
        $dateKey = $date->format('Y-m-d');
        $duration = (int) ceil($durationHours);

        // Define available time slots (working hours: 8:00 - 18:00)
        $availableStarts = [8, 9, 10, 11, 13, 14, 15, 16]; // Skip 12 for lunch

        // Shuffle to get varied distribution
        shuffle($availableStarts);

        foreach ($availableStarts as $startHour) {
            $endHour = $startHour + $duration;

            // Don't go past 18:00
            if ($endHour > 18) {
                continue;
            }

            // Skip lunch time overlap
            if ($startHour < 13 && $endHour > 12) {
                continue;
            }

            // Check if this slot overlaps with existing slots
            if (! $this->isSlotUsed($userId, $dateKey, $startHour, $endHour)) {
                $this->markSlotUsed($userId, $date, $startHour, $endHour);

                return [$startHour, $endHour];
            }
        }

        return null;
    }

    /**
     * Check if a time slot is already used.
     */
    private function isSlotUsed(int $userId, string $dateKey, int $startHour, int $endHour): bool
    {
        if (! isset($this->usedSlots[$userId][$dateKey])) {
            return false;
        }

        foreach ($this->usedSlots[$userId][$dateKey] as $slot) {
            // Check for overlap: new start < existing end AND new end > existing start
            if ($startHour < $slot[1] && $endHour > $slot[0]) {
                return true;
            }
        }

        return false;
    }

    /**
     * Mark a time slot as used.
     */
    private function markSlotUsed(int $userId, Carbon $date, int $startHour, int $endHour): void
    {
        $dateKey = $date->format('Y-m-d');

        if (! isset($this->usedSlots[$userId])) {
            $this->usedSlots[$userId] = [];
        }

        if (! isset($this->usedSlots[$userId][$dateKey])) {
            $this->usedSlots[$userId][$dateKey] = [];
        }

        $this->usedSlots[$userId][$dateKey][] = [$startHour, $endHour];
    }

    private function createRecurringEvents(User $user, Workspace $workspace, int $userIndex): int
    {
        $count = 0;

        // Weekly team meeting - different days for different users
        $weekDays = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];
        $meetingDay = $weekDays[$userIndex % 5];
        $meetingHour = 9 + $userIndex; // 9:00, 10:00 for first two users

        CalendarEvent::create([
            'title' => 'Wöchentliches Team-Meeting',
            'description' => 'Regelmäßige Teambesprechung jeden '.$meetingDay,
            'location' => 'Konferenzraum',
            'starts_at' => Carbon::parse("next {$meetingDay}")->setTime($meetingHour, 0),
            'ends_at' => Carbon::parse("next {$meetingDay}")->setTime($meetingHour + 1, 0),
            'all_day' => false,
            'status' => EventStatus::Confirmed,
            'event_type' => EventType::Meeting,
            'source_type' => EventSource::Manual,
            'recurrence_pattern' => RecurrencePattern::Weekly,
            'recurrence_end_date' => Carbon::now()->addMonths(3),
            'created_by' => $user->id,
            'workspace_id' => $workspace->id,
        ]);
        $count++;

        // Daily standup - only for first user
        if ($userIndex === 0) {
            CalendarEvent::create([
                'title' => 'Daily Standup',
                'description' => 'Tägliches kurzes Update',
                'location' => 'Online',
                'starts_at' => Carbon::tomorrow()->setTime(8, 30),
                'ends_at' => Carbon::tomorrow()->setTime(8, 45),
                'all_day' => false,
                'status' => EventStatus::Confirmed,
                'event_type' => EventType::Call,
                'source_type' => EventSource::Manual,
                'recurrence_pattern' => RecurrencePattern::Daily,
                'recurrence_end_date' => Carbon::now()->addMonth(),
                'created_by' => $user->id,
                'workspace_id' => $workspace->id,
            ]);
            $count++;
        }

        return $count;
    }

    private function createMultiDayEvents(User $user, Workspace $workspace): int
    {
        $count = 0;

        // 3-day conference
        CalendarEvent::create([
            'title' => 'Fachkonferenz',
            'description' => 'Branchenmesse und Konferenz',
            'location' => 'Messezentrum',
            'starts_at' => Carbon::now()->addDays(10)->setTime(8, 0),
            'ends_at' => Carbon::now()->addDays(12)->setTime(18, 0),
            'all_day' => false,
            'status' => EventStatus::Confirmed,
            'event_type' => EventType::Other,
            'custom_type_label' => 'Konferenz',
            'source_type' => EventSource::Manual,
            'recurrence_pattern' => RecurrencePattern::None,
            'created_by' => $user->id,
            'workspace_id' => $workspace->id,
        ]);
        $count++;

        // 2-day training
        CalendarEvent::create([
            'title' => 'Produktschulung',
            'description' => 'Intensive Schulung für neue Produktlinie',
            'location' => 'Schulungszentrum',
            'starts_at' => Carbon::now()->addDays(7)->setTime(9, 0),
            'ends_at' => Carbon::now()->addDays(8)->setTime(17, 0),
            'all_day' => false,
            'status' => EventStatus::Confirmed,
            'event_type' => EventType::Meeting,
            'source_type' => EventSource::Manual,
            'recurrence_pattern' => RecurrencePattern::None,
            'created_by' => $user->id,
            'workspace_id' => $workspace->id,
        ]);
        $count++;

        return $count;
    }

    private function createAllDayEvents($users, Workspace $workspace): int
    {
        $count = 0;

        // Company holiday (for first user)
        $user = $users->first();
        CalendarEvent::create([
            'title' => 'Betriebsurlaub',
            'description' => 'Geschlossen',
            'all_day' => true,
            'starts_at' => Carbon::now()->addDays(20)->startOfDay(),
            'ends_at' => Carbon::now()->addDays(20)->endOfDay(),
            'status' => EventStatus::Confirmed,
            'event_type' => EventType::Other,
            'custom_type_label' => 'Urlaub',
            'source_type' => EventSource::Manual,
            'recurrence_pattern' => RecurrencePattern::None,
            'created_by' => $user->id,
            'workspace_id' => $workspace->id,
        ]);
        $count++;

        // Trade show (for second user if exists)
        $user = $users->skip(1)->first() ?? $users->first();
        CalendarEvent::create([
            'title' => 'Messebesuch',
            'description' => 'Ganztägiger Messebesuch',
            'location' => 'Messe München',
            'all_day' => true,
            'starts_at' => Carbon::now()->addDays(15)->startOfDay(),
            'ends_at' => Carbon::now()->addDays(15)->endOfDay(),
            'status' => EventStatus::Confirmed,
            'event_type' => EventType::Visit,
            'source_type' => EventSource::Manual,
            'recurrence_pattern' => RecurrencePattern::None,
            'created_by' => $user->id,
            'workspace_id' => $workspace->id,
        ]);
        $count++;

        return $count;
    }
}
