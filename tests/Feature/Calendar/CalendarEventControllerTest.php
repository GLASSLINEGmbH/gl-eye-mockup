<?php

namespace Tests\Feature\Calendar;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Src\Domain\Authorization\Entities\Role;
use Src\Domain\Authorization\Seeders\AuthorizationSeeder;
use Src\Domain\Calendar\Entities\CalendarEvent;
use Src\Domain\Users\Entities\User;
use Src\Domain\Workspace\Entities\Workspace;
use Tests\TestCase;

class CalendarEventControllerTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected User $regularUser;

    protected User $otherUser;

    protected Workspace $workspace;

    protected function setUp(): void
    {
        parent::setUp();

        // Enable calendar feature for tests
        config(['features.calendar_enabled' => true]);

        // Seed roles
        $this->seed(AuthorizationSeeder::class);

        // Create workspace
        $this->workspace = Workspace::factory()->create();

        // Create super admin
        $this->admin = User::factory()->create();
        $this->admin->workspaces()->attach($this->workspace);
        $this->admin->setActiveWorkspace($this->workspace->id);
        $this->admin->roles()->attach(
            Role::where('name', 'Super Admin')->first()
        );

        // Create regular users
        $this->regularUser = User::factory()->create();
        $this->regularUser->workspaces()->attach($this->workspace);
        $this->regularUser->setActiveWorkspace($this->workspace->id);

        $this->otherUser = User::factory()->create();
        $this->otherUser->workspaces()->attach($this->workspace);
        $this->otherUser->setActiveWorkspace($this->workspace->id);
    }

    // ==================== INDEX ====================

    public function test_authenticated_user_can_access_calendar_index(): void
    {
        $response = $this->actingAs($this->regularUser)->get('/calendar');

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page->component('Calendar/Index'));
    }

    public function test_guest_cannot_access_calendar(): void
    {
        $response = $this->get('/calendar');

        $response->assertRedirect('/login');
    }

    public function test_calendar_index_returns_required_data(): void
    {
        $response = $this->actingAs($this->regularUser)->get('/calendar');

        $response->assertInertia(fn ($page) => $page
            ->has('events')
            ->has('filters')
            ->has('eventTypes')
            ->has('eventStatuses')
            ->has('recurrencePatterns')
            ->has('users')
        );
    }

    public function test_user_sees_their_own_events(): void
    {
        CalendarEvent::factory()->create([
            'created_by' => $this->regularUser->id,
            'workspace_id' => $this->workspace->id,
            'title' => 'My Event',
        ]);

        $response = $this->actingAs($this->regularUser)->get('/calendar');

        $response->assertInertia(fn ($page) => $page->has('events'));
    }

    public function test_admin_sees_all_events(): void
    {
        CalendarEvent::factory()->count(3)->create([
            'workspace_id' => $this->workspace->id,
        ]);

        $response = $this->actingAs($this->admin)->get('/calendar');

        $response->assertInertia(fn ($page) => $page->has('events'));
    }

    // ==================== STORE ====================

    public function test_user_can_create_event(): void
    {
        $eventData = [
            'title' => 'Team Meeting',
            'description' => 'Weekly sync',
            'starts_at' => now()->addDay()->format('Y-m-d H:i:s'),
            'ends_at' => now()->addDay()->addHour()->format('Y-m-d H:i:s'),
            'event_type' => 'meeting',
            'status' => 'pending',
        ];

        $response = $this->actingAs($this->regularUser)->post('/calendar/events', $eventData);

        $response->assertRedirect('/calendar');
        $this->assertDatabaseHas('calendar_events', [
            'title' => 'Team Meeting',
            'created_by' => $this->regularUser->id,
        ]);
    }

    public function test_event_creation_validates_required_fields(): void
    {
        $response = $this->actingAs($this->regularUser)->post('/calendar/events', [
            'description' => 'Missing title',
        ]);

        $response->assertSessionHasErrors(['title', 'starts_at', 'ends_at']);
    }

    public function test_event_creation_validates_date_order(): void
    {
        $response = $this->actingAs($this->regularUser)->post('/calendar/events', [
            'title' => 'Invalid Event',
            'starts_at' => now()->addDay()->format('Y-m-d H:i:s'),
            'ends_at' => now()->subDay()->format('Y-m-d H:i:s'), // Before start
            'event_type' => 'meeting',
            'status' => 'pending',
        ]);

        $response->assertSessionHasErrors(['ends_at']);
    }

    // ==================== UPDATE ====================

    public function test_event_creator_can_update_own_event(): void
    {
        $event = CalendarEvent::factory()->create([
            'created_by' => $this->regularUser->id,
            'workspace_id' => $this->workspace->id,
            'title' => 'Original Title',
        ]);

        $response = $this->actingAs($this->regularUser)->put("/calendar/events/{$event->id}", [
            'title' => 'Updated Title',
            'starts_at' => $event->starts_at->format('Y-m-d H:i:s'),
            'ends_at' => $event->ends_at->format('Y-m-d H:i:s'),
            'event_type' => $event->event_type->value,
            'status' => $event->status->value,
        ]);

        $response->assertRedirect('/calendar');
        $event->refresh();
        $this->assertEquals('Updated Title', $event->title);
    }

    public function test_other_user_cannot_update_event(): void
    {
        $event = CalendarEvent::factory()->create([
            'created_by' => $this->regularUser->id,
            'workspace_id' => $this->workspace->id,
        ]);

        $response = $this->actingAs($this->otherUser)->put("/calendar/events/{$event->id}", [
            'title' => 'Hacked Title',
        ]);

        $response->assertStatus(403);
    }

    public function test_admin_can_update_any_event(): void
    {
        $event = CalendarEvent::factory()->create([
            'created_by' => $this->regularUser->id,
            'workspace_id' => $this->workspace->id,
            'title' => 'Original',
        ]);

        $response = $this->actingAs($this->admin)->put("/calendar/events/{$event->id}", [
            'title' => 'Admin Updated',
            'starts_at' => $event->starts_at->format('Y-m-d H:i:s'),
            'ends_at' => $event->ends_at->format('Y-m-d H:i:s'),
            'event_type' => $event->event_type->value,
            'status' => $event->status->value,
        ]);

        $response->assertRedirect('/calendar');
        $event->refresh();
        $this->assertEquals('Admin Updated', $event->title);
    }

    // ==================== DESTROY ====================

    public function test_event_creator_can_delete_own_event(): void
    {
        $event = CalendarEvent::factory()->create([
            'created_by' => $this->regularUser->id,
            'workspace_id' => $this->workspace->id,
        ]);

        $response = $this->actingAs($this->regularUser)->delete("/calendar/events/{$event->id}");

        $response->assertRedirect('/calendar');
        $this->assertDatabaseMissing('calendar_events', ['id' => $event->id]);
    }

    public function test_other_user_cannot_delete_event(): void
    {
        $event = CalendarEvent::factory()->create([
            'created_by' => $this->regularUser->id,
            'workspace_id' => $this->workspace->id,
        ]);

        $response = $this->actingAs($this->otherUser)->delete("/calendar/events/{$event->id}");

        $response->assertStatus(403);
        $this->assertDatabaseHas('calendar_events', ['id' => $event->id]);
    }

    public function test_admin_can_delete_any_event(): void
    {
        $event = CalendarEvent::factory()->create([
            'created_by' => $this->regularUser->id,
            'workspace_id' => $this->workspace->id,
        ]);

        $response = $this->actingAs($this->admin)->delete("/calendar/events/{$event->id}");

        $response->assertRedirect('/calendar');
        $this->assertDatabaseMissing('calendar_events', ['id' => $event->id]);
    }

    // ==================== RECURRING EVENTS ====================

    public function test_recurring_event_can_be_created(): void
    {
        $eventData = [
            'title' => 'Daily Standup',
            'starts_at' => now()->addDay()->format('Y-m-d H:i:s'),
            'ends_at' => now()->addDay()->addMinutes(15)->format('Y-m-d H:i:s'),
            'event_type' => 'meeting',
            'status' => 'confirmed',
            'recurrence_pattern' => 'daily',
            'recurrence_end_date' => now()->addDays(30)->format('Y-m-d'),
        ];

        $response = $this->actingAs($this->regularUser)->post('/calendar/events', $eventData);

        $response->assertRedirect('/calendar');
        $this->assertDatabaseHas('calendar_events', [
            'title' => 'Daily Standup',
            'recurrence_pattern' => 'daily',
        ]);
    }

    public function test_recurring_event_requires_end_date(): void
    {
        $eventData = [
            'title' => 'Weekly Meeting',
            'starts_at' => now()->addDay()->format('Y-m-d H:i:s'),
            'ends_at' => now()->addDay()->addHour()->format('Y-m-d H:i:s'),
            'event_type' => 'meeting',
            'recurrence_pattern' => 'weekly',
            // Missing recurrence_end_date
        ];

        $response = $this->actingAs($this->regularUser)->post('/calendar/events', $eventData);

        $response->assertSessionHasErrors(['recurrence_end_date']);
    }

    public function test_can_create_weekly_recurring_event(): void
    {
        $eventData = [
            'title' => 'Weekly Review',
            'starts_at' => now()->addDay()->format('Y-m-d H:i:s'),
            'ends_at' => now()->addDay()->addHour()->format('Y-m-d H:i:s'),
            'event_type' => 'meeting',
            'recurrence_pattern' => 'weekly',
            'recurrence_end_date' => now()->addWeeks(8)->format('Y-m-d'),
        ];

        $response = $this->actingAs($this->regularUser)->post('/calendar/events', $eventData);

        $response->assertRedirect('/calendar');
        $this->assertDatabaseHas('calendar_events', [
            'title' => 'Weekly Review',
            'recurrence_pattern' => 'weekly',
        ]);
    }

    public function test_can_create_monthly_recurring_event(): void
    {
        $eventData = [
            'title' => 'Monthly Planning',
            'starts_at' => now()->addDay()->format('Y-m-d H:i:s'),
            'ends_at' => now()->addDay()->addHours(2)->format('Y-m-d H:i:s'),
            'event_type' => 'meeting',
            'recurrence_pattern' => 'monthly',
            'recurrence_end_date' => now()->addMonths(6)->format('Y-m-d'),
        ];

        $response = $this->actingAs($this->regularUser)->post('/calendar/events', $eventData);

        $response->assertRedirect('/calendar');
        $this->assertDatabaseHas('calendar_events', [
            'title' => 'Monthly Planning',
            'recurrence_pattern' => 'monthly',
        ]);
    }

    public function test_can_create_yearly_recurring_event(): void
    {
        $eventData = [
            'title' => 'Annual Conference',
            'starts_at' => now()->addMonth()->format('Y-m-d H:i:s'),
            'ends_at' => now()->addMonth()->addDays(3)->format('Y-m-d H:i:s'),
            'event_type' => 'meeting',
            'recurrence_pattern' => 'yearly',
            'recurrence_end_date' => now()->addYears(5)->format('Y-m-d'),
        ];

        $response = $this->actingAs($this->regularUser)->post('/calendar/events', $eventData);

        $response->assertRedirect('/calendar');
        $this->assertDatabaseHas('calendar_events', [
            'title' => 'Annual Conference',
            'recurrence_pattern' => 'yearly',
        ]);
    }

    public function test_recurrence_end_date_must_be_after_starts_at(): void
    {
        $eventData = [
            'title' => 'Invalid Recurring Event',
            'starts_at' => now()->addWeek()->format('Y-m-d H:i:s'),
            'ends_at' => now()->addWeek()->addHour()->format('Y-m-d H:i:s'),
            'event_type' => 'meeting',
            'recurrence_pattern' => 'daily',
            'recurrence_end_date' => now()->format('Y-m-d'), // Before starts_at
        ];

        $response = $this->actingAs($this->regularUser)->post('/calendar/events', $eventData);

        $response->assertSessionHasErrors(['recurrence_end_date']);
    }

    // ==================== ALL OPTIONAL FIELDS ====================

    public function test_can_create_event_with_all_optional_fields(): void
    {
        $eventData = [
            'title' => 'Complete Event',
            'description' => 'This is a detailed description of the event.',
            'location' => '123 Main Street, Conference Room A',
            'starts_at' => now()->addDay()->format('Y-m-d H:i:s'),
            'ends_at' => now()->addDay()->addHours(2)->format('Y-m-d H:i:s'),
            'all_day' => false,
            'color' => '#FF5733',
            'event_type' => 'meeting',
            'status' => 'confirmed',
            'recurrence_pattern' => 'none',
        ];

        $response = $this->actingAs($this->regularUser)->post('/calendar/events', $eventData);

        $response->assertRedirect('/calendar');
        $this->assertDatabaseHas('calendar_events', [
            'title' => 'Complete Event',
            'description' => 'This is a detailed description of the event.',
            'location' => '123 Main Street, Conference Room A',
            'all_day' => false,
            'color' => '#FF5733',
            'status' => 'confirmed',
        ]);
    }

    public function test_can_create_all_day_event(): void
    {
        $eventData = [
            'title' => 'All Day Conference',
            'starts_at' => now()->addDay()->startOfDay()->format('Y-m-d H:i:s'),
            'ends_at' => now()->addDay()->endOfDay()->format('Y-m-d H:i:s'),
            'event_type' => 'meeting',
            'all_day' => true,
        ];

        $response = $this->actingAs($this->regularUser)->post('/calendar/events', $eventData);

        $response->assertRedirect('/calendar');
        $this->assertDatabaseHas('calendar_events', [
            'title' => 'All Day Conference',
            'all_day' => true,
        ]);
    }

    public function test_can_create_event_with_custom_color(): void
    {
        $eventData = [
            'title' => 'Colored Event',
            'starts_at' => now()->addDay()->format('Y-m-d H:i:s'),
            'ends_at' => now()->addDay()->addHour()->format('Y-m-d H:i:s'),
            'event_type' => 'meeting',
            'color' => '#3B82F6',
        ];

        $response = $this->actingAs($this->regularUser)->post('/calendar/events', $eventData);

        $response->assertRedirect('/calendar');
        $this->assertDatabaseHas('calendar_events', [
            'title' => 'Colored Event',
            'color' => '#3B82F6',
        ]);
    }

    public function test_color_validation_rejects_invalid_format(): void
    {
        $eventData = [
            'title' => 'Invalid Color Event',
            'starts_at' => now()->addDay()->format('Y-m-d H:i:s'),
            'ends_at' => now()->addDay()->addHour()->format('Y-m-d H:i:s'),
            'event_type' => 'meeting',
            'color' => 'blue', // Invalid format
        ];

        $response = $this->actingAs($this->regularUser)->post('/calendar/events', $eventData);

        $response->assertSessionHasErrors(['color']);
    }

    public function test_color_validation_rejects_short_hex(): void
    {
        $eventData = [
            'title' => 'Short Color Event',
            'starts_at' => now()->addDay()->format('Y-m-d H:i:s'),
            'ends_at' => now()->addDay()->addHour()->format('Y-m-d H:i:s'),
            'event_type' => 'meeting',
            'color' => '#FFF', // Too short
        ];

        $response = $this->actingAs($this->regularUser)->post('/calendar/events', $eventData);

        $response->assertSessionHasErrors(['color']);
    }

    // ==================== EVENT TYPE TESTS ====================

    public function test_can_create_visit_type_event(): void
    {
        $eventData = [
            'title' => 'Client Visit',
            'starts_at' => now()->addDay()->format('Y-m-d H:i:s'),
            'ends_at' => now()->addDay()->addHours(2)->format('Y-m-d H:i:s'),
            'event_type' => 'visit',
        ];

        $response = $this->actingAs($this->regularUser)->post('/calendar/events', $eventData);

        $response->assertRedirect('/calendar');
        $this->assertDatabaseHas('calendar_events', [
            'title' => 'Client Visit',
            'event_type' => 'visit',
        ]);
    }

    public function test_can_create_meeting_type_event(): void
    {
        $eventData = [
            'title' => 'Team Meeting',
            'starts_at' => now()->addDay()->format('Y-m-d H:i:s'),
            'ends_at' => now()->addDay()->addHour()->format('Y-m-d H:i:s'),
            'event_type' => 'meeting',
        ];

        $response = $this->actingAs($this->regularUser)->post('/calendar/events', $eventData);

        $response->assertRedirect('/calendar');
        $this->assertDatabaseHas('calendar_events', [
            'title' => 'Team Meeting',
            'event_type' => 'meeting',
        ]);
    }

    public function test_can_create_call_type_event(): void
    {
        $eventData = [
            'title' => 'Conference Call',
            'starts_at' => now()->addDay()->format('Y-m-d H:i:s'),
            'ends_at' => now()->addDay()->addMinutes(30)->format('Y-m-d H:i:s'),
            'event_type' => 'call',
        ];

        $response = $this->actingAs($this->regularUser)->post('/calendar/events', $eventData);

        $response->assertRedirect('/calendar');
        $this->assertDatabaseHas('calendar_events', [
            'title' => 'Conference Call',
            'event_type' => 'call',
        ]);
    }

    public function test_other_event_type_requires_custom_label(): void
    {
        $eventData = [
            'title' => 'Custom Event',
            'starts_at' => now()->addDay()->format('Y-m-d H:i:s'),
            'ends_at' => now()->addDay()->addHour()->format('Y-m-d H:i:s'),
            'event_type' => 'other',
            // Missing custom_type_label
        ];

        $response = $this->actingAs($this->regularUser)->post('/calendar/events', $eventData);

        $response->assertSessionHasErrors(['custom_type_label']);
    }

    public function test_can_create_other_type_event_with_custom_label(): void
    {
        $eventData = [
            'title' => 'Training Session',
            'starts_at' => now()->addDay()->format('Y-m-d H:i:s'),
            'ends_at' => now()->addDay()->addHours(3)->format('Y-m-d H:i:s'),
            'event_type' => 'other',
            'custom_type_label' => 'Training',
        ];

        $response = $this->actingAs($this->regularUser)->post('/calendar/events', $eventData);

        $response->assertRedirect('/calendar');
        $this->assertDatabaseHas('calendar_events', [
            'title' => 'Training Session',
            'event_type' => 'other',
            'custom_type_label' => 'Training',
        ]);
    }

    // ==================== EVENT STATUS TESTS ====================

    public function test_can_create_event_with_pending_status(): void
    {
        $eventData = [
            'title' => 'Pending Event',
            'starts_at' => now()->addDay()->format('Y-m-d H:i:s'),
            'ends_at' => now()->addDay()->addHour()->format('Y-m-d H:i:s'),
            'event_type' => 'meeting',
            'status' => 'pending',
        ];

        $response = $this->actingAs($this->regularUser)->post('/calendar/events', $eventData);

        $response->assertRedirect('/calendar');
        $this->assertDatabaseHas('calendar_events', [
            'title' => 'Pending Event',
            'status' => 'pending',
        ]);
    }

    public function test_can_create_event_with_confirmed_status(): void
    {
        $eventData = [
            'title' => 'Confirmed Event',
            'starts_at' => now()->addDay()->format('Y-m-d H:i:s'),
            'ends_at' => now()->addDay()->addHour()->format('Y-m-d H:i:s'),
            'event_type' => 'meeting',
            'status' => 'confirmed',
        ];

        $response = $this->actingAs($this->regularUser)->post('/calendar/events', $eventData);

        $response->assertRedirect('/calendar');
        $this->assertDatabaseHas('calendar_events', [
            'title' => 'Confirmed Event',
            'status' => 'confirmed',
        ]);
    }

    public function test_can_create_event_with_cancelled_status(): void
    {
        $eventData = [
            'title' => 'Cancelled Event',
            'starts_at' => now()->addDay()->format('Y-m-d H:i:s'),
            'ends_at' => now()->addDay()->addHour()->format('Y-m-d H:i:s'),
            'event_type' => 'meeting',
            'status' => 'cancelled',
        ];

        $response = $this->actingAs($this->regularUser)->post('/calendar/events', $eventData);

        $response->assertRedirect('/calendar');
        $this->assertDatabaseHas('calendar_events', [
            'title' => 'Cancelled Event',
            'status' => 'cancelled',
        ]);
    }

    public function test_can_update_event_status(): void
    {
        $event = CalendarEvent::factory()->create([
            'created_by' => $this->regularUser->id,
            'workspace_id' => $this->workspace->id,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->regularUser)->put("/calendar/events/{$event->id}", [
            'title' => $event->title,
            'starts_at' => $event->starts_at->format('Y-m-d H:i:s'),
            'ends_at' => $event->ends_at->format('Y-m-d H:i:s'),
            'event_type' => $event->event_type->value,
            'status' => 'confirmed',
        ]);

        $response->assertRedirect('/calendar');
        $event->refresh();
        $this->assertEquals('confirmed', $event->status->value);
    }

    // ==================== FIELD LENGTH VALIDATION ====================

    public function test_title_cannot_exceed_max_length(): void
    {
        $eventData = [
            'title' => str_repeat('a', 256), // Exceeds 255
            'starts_at' => now()->addDay()->format('Y-m-d H:i:s'),
            'ends_at' => now()->addDay()->addHour()->format('Y-m-d H:i:s'),
            'event_type' => 'meeting',
        ];

        $response = $this->actingAs($this->regularUser)->post('/calendar/events', $eventData);

        $response->assertSessionHasErrors(['title']);
    }

    public function test_description_cannot_exceed_max_length(): void
    {
        $eventData = [
            'title' => 'Test Event',
            'description' => str_repeat('a', 5001), // Exceeds 5000
            'starts_at' => now()->addDay()->format('Y-m-d H:i:s'),
            'ends_at' => now()->addDay()->addHour()->format('Y-m-d H:i:s'),
            'event_type' => 'meeting',
        ];

        $response = $this->actingAs($this->regularUser)->post('/calendar/events', $eventData);

        $response->assertSessionHasErrors(['description']);
    }

    public function test_location_cannot_exceed_max_length(): void
    {
        $eventData = [
            'title' => 'Test Event',
            'location' => str_repeat('a', 256), // Exceeds 255
            'starts_at' => now()->addDay()->format('Y-m-d H:i:s'),
            'ends_at' => now()->addDay()->addHour()->format('Y-m-d H:i:s'),
            'event_type' => 'meeting',
        ];

        $response = $this->actingAs($this->regularUser)->post('/calendar/events', $eventData);

        $response->assertSessionHasErrors(['location']);
    }

    public function test_custom_type_label_cannot_exceed_max_length(): void
    {
        $eventData = [
            'title' => 'Test Event',
            'starts_at' => now()->addDay()->format('Y-m-d H:i:s'),
            'ends_at' => now()->addDay()->addHour()->format('Y-m-d H:i:s'),
            'event_type' => 'other',
            'custom_type_label' => str_repeat('a', 101), // Exceeds 100
        ];

        $response = $this->actingAs($this->regularUser)->post('/calendar/events', $eventData);

        $response->assertSessionHasErrors(['custom_type_label']);
    }

    // ==================== PARTICIPANT TESTS ====================

    public function test_can_create_event_with_user_participants(): void
    {
        $participant1 = User::factory()->create();
        $participant1->workspaces()->attach($this->workspace);
        $participant2 = User::factory()->create();
        $participant2->workspaces()->attach($this->workspace);

        $eventData = [
            'title' => 'Team Meeting',
            'starts_at' => now()->addDay()->format('Y-m-d H:i:s'),
            'ends_at' => now()->addDay()->addHour()->format('Y-m-d H:i:s'),
            'event_type' => 'meeting',
            'user_ids' => [$participant1->id, $participant2->id],
        ];

        $response = $this->actingAs($this->regularUser)->post('/calendar/events', $eventData);

        $response->assertRedirect('/calendar');

        $event = CalendarEvent::where('title', 'Team Meeting')->first();
        $this->assertNotNull($event);

        // Check participants (including organizer)
        $this->assertEquals(3, $event->userParticipants()->count()); // Organizer + 2 participants
        $this->assertTrue($event->userParticipants()->where('participant_id', $participant1->id)->exists());
        $this->assertTrue($event->userParticipants()->where('participant_id', $participant2->id)->exists());
    }

    public function test_can_create_event_with_customer_participants(): void
    {
        $customer1 = \Src\Domain\Customers\Entities\Customer::factory()->create([
            'workspace_id' => $this->workspace->id,
        ]);
        $customer2 = \Src\Domain\Customers\Entities\Customer::factory()->create([
            'workspace_id' => $this->workspace->id,
        ]);

        $eventData = [
            'title' => 'Customer Meeting',
            'starts_at' => now()->addDay()->format('Y-m-d H:i:s'),
            'ends_at' => now()->addDay()->addHour()->format('Y-m-d H:i:s'),
            'event_type' => 'meeting',
            'customer_ids' => [$customer1->id, $customer2->id],
        ];

        $response = $this->actingAs($this->regularUser)->post('/calendar/events', $eventData);

        $response->assertRedirect('/calendar');

        $event = CalendarEvent::where('title', 'Customer Meeting')->first();
        $this->assertNotNull($event);
        $this->assertEquals(2, $event->customerParticipants()->count());
    }

    public function test_can_create_event_with_lead_participants(): void
    {
        $lead1 = \Src\Domain\Leads\Entities\Lead::factory()->create([
            'workspace_id' => $this->workspace->id,
        ]);
        $lead2 = \Src\Domain\Leads\Entities\Lead::factory()->create([
            'workspace_id' => $this->workspace->id,
        ]);

        $eventData = [
            'title' => 'Lead Meeting',
            'starts_at' => now()->addDay()->format('Y-m-d H:i:s'),
            'ends_at' => now()->addDay()->addHour()->format('Y-m-d H:i:s'),
            'event_type' => 'meeting',
            'lead_ids' => [$lead1->id, $lead2->id],
        ];

        $response = $this->actingAs($this->regularUser)->post('/calendar/events', $eventData);

        $response->assertRedirect('/calendar');

        $event = CalendarEvent::where('title', 'Lead Meeting')->first();
        $this->assertNotNull($event);
        $this->assertEquals(2, $event->leadParticipants()->count());
    }

    public function test_can_create_event_with_mixed_participants(): void
    {
        $user = User::factory()->create();
        $user->workspaces()->attach($this->workspace);

        $customer = \Src\Domain\Customers\Entities\Customer::factory()->create([
            'workspace_id' => $this->workspace->id,
        ]);

        $lead = \Src\Domain\Leads\Entities\Lead::factory()->create([
            'workspace_id' => $this->workspace->id,
        ]);

        $eventData = [
            'title' => 'Mixed Meeting',
            'starts_at' => now()->addDay()->format('Y-m-d H:i:s'),
            'ends_at' => now()->addDay()->addHour()->format('Y-m-d H:i:s'),
            'event_type' => 'meeting',
            'user_ids' => [$user->id],
            'customer_ids' => [$customer->id],
            'lead_ids' => [$lead->id],
        ];

        $response = $this->actingAs($this->regularUser)->post('/calendar/events', $eventData);

        $response->assertRedirect('/calendar');

        $event = CalendarEvent::where('title', 'Mixed Meeting')->first();
        $this->assertNotNull($event);
        $this->assertEquals(2, $event->userParticipants()->count()); // Organizer + 1 user
        $this->assertEquals(1, $event->customerParticipants()->count());
        $this->assertEquals(1, $event->leadParticipants()->count());
    }

    public function test_creator_is_automatically_added_as_organizer(): void
    {
        $eventData = [
            'title' => 'My Event',
            'starts_at' => now()->addDay()->format('Y-m-d H:i:s'),
            'ends_at' => now()->addDay()->addHour()->format('Y-m-d H:i:s'),
            'event_type' => 'meeting',
        ];

        $response = $this->actingAs($this->regularUser)->post('/calendar/events', $eventData);

        $response->assertRedirect('/calendar');

        $event = CalendarEvent::where('title', 'My Event')->first();
        $this->assertNotNull($event);

        $organizer = $event->userParticipants()->where('role', 'organizer')->first();
        $this->assertNotNull($organizer);
        $this->assertEquals($this->regularUser->id, $organizer->participant_id);
    }

    public function test_can_update_user_participants(): void
    {
        $participant1 = User::factory()->create();
        $participant1->workspaces()->attach($this->workspace);
        $participant2 = User::factory()->create();
        $participant2->workspaces()->attach($this->workspace);
        $participant3 = User::factory()->create();
        $participant3->workspaces()->attach($this->workspace);

        $event = CalendarEvent::factory()->create([
            'created_by' => $this->regularUser->id,
            'workspace_id' => $this->workspace->id,
        ]);

        // Add initial participants
        $event->addUserParticipant($this->regularUser, 'organizer', 'accepted');
        $event->addUserParticipant($participant1, 'other', 'pending');

        // Update to replace participant1 with participant2 and participant3
        $response = $this->actingAs($this->regularUser)->put("/calendar/events/{$event->id}", [
            'title' => $event->title,
            'starts_at' => $event->starts_at->format('Y-m-d H:i:s'),
            'ends_at' => $event->ends_at->format('Y-m-d H:i:s'),
            'event_type' => $event->event_type->value,
            'status' => $event->status->value,
            'user_ids' => [$participant2->id, $participant3->id],
        ]);

        $response->assertRedirect('/calendar');

        $event->refresh();
        // Should have organizer + 2 new participants = 3 total
        $this->assertEquals(3, $event->userParticipants()->count());
        $this->assertFalse($event->userParticipants()->where('participant_id', $participant1->id)->exists());
        $this->assertTrue($event->userParticipants()->where('participant_id', $participant2->id)->exists());
        $this->assertTrue($event->userParticipants()->where('participant_id', $participant3->id)->exists());
        // Organizer should still exist
        $this->assertTrue($event->userParticipants()->where('participant_id', $this->regularUser->id)->where('role', 'organizer')->exists());
    }

    public function test_organizer_is_not_removed_when_updating_participants(): void
    {
        $event = CalendarEvent::factory()->create([
            'created_by' => $this->regularUser->id,
            'workspace_id' => $this->workspace->id,
        ]);

        $event->addUserParticipant($this->regularUser, 'organizer', 'accepted');

        // Update with empty user_ids
        $response = $this->actingAs($this->regularUser)->put("/calendar/events/{$event->id}", [
            'title' => $event->title,
            'starts_at' => $event->starts_at->format('Y-m-d H:i:s'),
            'ends_at' => $event->ends_at->format('Y-m-d H:i:s'),
            'event_type' => $event->event_type->value,
            'status' => $event->status->value,
            'user_ids' => [],
        ]);

        $response->assertRedirect('/calendar');

        $event->refresh();
        // Organizer should still exist
        $this->assertEquals(1, $event->userParticipants()->count());
        $this->assertTrue($event->userParticipants()->where('role', 'organizer')->exists());
    }

    // ==================== UPDATE ALL FIELDS ====================

    public function test_can_update_all_event_fields(): void
    {
        $event = CalendarEvent::factory()->create([
            'created_by' => $this->regularUser->id,
            'workspace_id' => $this->workspace->id,
            'title' => 'Original Title',
            'description' => 'Original description',
            'location' => 'Original location',
            'all_day' => false,
            'color' => '#FF0000',
            'status' => 'pending',
            'event_type' => 'meeting',
        ]);

        $response = $this->actingAs($this->regularUser)->put("/calendar/events/{$event->id}", [
            'title' => 'Updated Title',
            'description' => 'Updated description',
            'location' => 'Updated location',
            'starts_at' => now()->addDays(2)->format('Y-m-d H:i:s'),
            'ends_at' => now()->addDays(2)->addHours(3)->format('Y-m-d H:i:s'),
            'all_day' => true,
            'color' => '#00FF00',
            'status' => 'confirmed',
            'event_type' => 'call',
        ]);

        $response->assertRedirect('/calendar');

        $event->refresh();
        $this->assertEquals('Updated Title', $event->title);
        $this->assertEquals('Updated description', $event->description);
        $this->assertEquals('Updated location', $event->location);
        $this->assertTrue($event->all_day);
        $this->assertEquals('#00FF00', $event->color);
        $this->assertEquals('confirmed', $event->status->value);
        $this->assertEquals('call', $event->event_type->value);
    }

    public function test_can_update_event_to_other_type_with_custom_label(): void
    {
        $event = CalendarEvent::factory()->create([
            'created_by' => $this->regularUser->id,
            'workspace_id' => $this->workspace->id,
            'event_type' => 'meeting',
        ]);

        $response = $this->actingAs($this->regularUser)->put("/calendar/events/{$event->id}", [
            'title' => $event->title,
            'starts_at' => $event->starts_at->format('Y-m-d H:i:s'),
            'ends_at' => $event->ends_at->format('Y-m-d H:i:s'),
            'event_type' => 'other',
            'custom_type_label' => 'Workshop',
            'status' => $event->status->value,
        ]);

        $response->assertRedirect('/calendar');

        $event->refresh();
        $this->assertEquals('other', $event->event_type->value);
        $this->assertEquals('Workshop', $event->custom_type_label);
    }

    public function test_can_update_event_recurrence_pattern(): void
    {
        $event = CalendarEvent::factory()->create([
            'created_by' => $this->regularUser->id,
            'workspace_id' => $this->workspace->id,
            'recurrence_pattern' => 'none',
        ]);

        $response = $this->actingAs($this->regularUser)->put("/calendar/events/{$event->id}", [
            'title' => $event->title,
            'starts_at' => $event->starts_at->format('Y-m-d H:i:s'),
            'ends_at' => $event->ends_at->format('Y-m-d H:i:s'),
            'event_type' => $event->event_type->value,
            'status' => $event->status->value,
            'recurrence_pattern' => 'weekly',
            'recurrence_end_date' => now()->addWeeks(8)->format('Y-m-d'),
        ]);

        $response->assertRedirect('/calendar');

        $event->refresh();
        $this->assertEquals('weekly', $event->recurrence_pattern->value);
        $this->assertNotNull($event->recurrence_end_date);
    }
}
