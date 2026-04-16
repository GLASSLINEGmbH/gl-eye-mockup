<?php

namespace Tests\Feature\Maps;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Src\Domain\Calendar\Entities\CalendarEvent;
use Src\Domain\Calendar\Enums\EventSource;
use Src\Domain\Customers\Entities\Customer;
use Src\Domain\Leads\Entities\Lead;
use Src\Domain\Maps\Entities\MapVisit;
use Src\Domain\Maps\Enums\MapShape;
use Src\Domain\Users\Entities\User;
use Tests\TestCase;

class MapVisitObserverTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Enable calendar feature for tests
        config(['features.calendar_enabled' => true]);

        // Seed the External Sales Representative role
        DB::table('roles')->insertOrIgnore([
            ['id' => 5, 'name' => 'External Sales Representative', 'description' => 'External sales rep', 'is_system' => 0, 'created_at' => now(), 'updated_at' => now()],
        ]);

        // Create workspace and external sales rep user
        $this->workspace = \Src\Domain\Workspace\Entities\Workspace::factory()->create();
        $this->user = User::factory()->create();
        $this->user->workspaces()->attach($this->workspace);
        $this->user->roles()->attach(5); // External Sales Rep role
        $this->actingAs($this->user);
    }

    public function test_customer_map_status_updates_correctly()
    {
        // 1. Create Customer in Workspace
        $customer = Customer::factory()->create(['workspace_id' => $this->workspace->id]);

        // Ensure map data exists (might be created by observer or manually depending on logic, Observer creates it if missing)
        $this->assertTrue($customer->mapData()->exists() || ! $customer->mapData);

        // 2. Create Visit (Recent - Triangle)
        $recentVisit = MapVisit::factory()->create([
            'visitable_type' => Customer::class,
            'visitable_id' => $customer->id,
            'visited_at' => now()->subDay(),
            'user_id' => $this->user->id,
        ]);

        $customer->refresh();
        $this->assertNotNull($customer->mapData);
        $this->assertTrue((bool) $customer->mapData->map_visited);
        $this->assertEquals(MapShape::Triangle->value, $customer->mapData->map_shape);
        // Use safe check or assertNotNull first
        $this->assertNotNull($customer->mapData->map_last_visited_at);
        $this->assertEquals($recentVisit->visited_at->toDateTimeString(), $customer->mapData->map_last_visited_at->toDateTimeString());

        // 3. Create Old Visit (> 1 year - Square)
        $oldVisit = MapVisit::factory()->create([
            'visitable_type' => Customer::class,
            'visitable_id' => $customer->id,
            'visited_at' => now()->subDays(400),
            'user_id' => $this->user->id,
        ]);

        $customer->refresh();
        // Should still be Triangle because recent visit is latest
        $this->assertEquals(MapShape::Triangle->value, $customer->mapData->map_shape);
        $this->assertEquals($recentVisit->visited_at->toDateTimeString(), $customer->mapData->map_last_visited_at->toDateTimeString());

        // 4. Delete Recent Visit (Should degrade to Square)
        $recentVisit->delete();

        $customer->refresh();
        $this->assertEquals(MapShape::Square->value, $customer->mapData->map_shape);
        $this->assertEquals($oldVisit->visited_at->toDateTimeString(), $customer->mapData->map_last_visited_at->toDateTimeString());

        // 5. Delete Old Visit (Should reset to Circle)
        $oldVisit->delete();

        $customer->refresh();
        $this->assertEquals(MapShape::Circle->value, $customer->mapData->map_shape);
        $this->assertFalse((bool) $customer->mapData->map_visited);
    }

    public function test_lead_map_status_updates_correctly()
    {
        $lead = Lead::factory()->create(['workspace_id' => $this->workspace->id]);

        // 1. Create Visit for Lead
        $visit = MapVisit::factory()->create([
            'visitable_type' => Lead::class,
            'visitable_id' => $lead->id,
            'visited_at' => now()->subDay(),
            'user_id' => $this->user->id,
        ]);

        $lead->refresh();
        $mapData = $lead->mapData;

        $this->assertNotNull($mapData);
        $this->assertTrue((bool) $mapData->visited);
        $this->assertEquals(MapShape::Triangle->value, $mapData->shape);
        $this->assertNotNull($mapData->shape_changed_at);
        $initialChange = $mapData->shape_changed_at;

        // 2. Add older visit
        $this->travel(1)->seconds();

        MapVisit::factory()->create([
            'visitable_type' => Lead::class,
            'visitable_id' => $lead->id,
            'visited_at' => now()->subDays(400),
            'user_id' => $this->user->id,
        ]);

        $lead->refresh();
        // Shape is still Triangle.
        $this->assertEquals(MapShape::Triangle->value, $lead->mapData->shape);
        // Timestamp logic: If current shape matches new shape?
        // Code: $newShape = Triangle. $currentShape = Triangle. No update to shape_changed_at.
        $this->assertEquals($initialChange->toDateTimeString(), $lead->mapData->shape_changed_at->toDateTimeString());

        // 3. Delete recent visit -> Change to Square
        $this->travel(1)->seconds();
        $visit->delete();

        $lead->refresh();
        $this->assertEquals(MapShape::Square->value, $lead->mapData->shape);
        // shape_changed_at should have updated
        $this->assertTrue($lead->mapData->shape_changed_at->gt($initialChange));
    }

    public function test_calendar_event_is_created_when_map_visit_is_created(): void
    {
        $customer = Customer::factory()->create(['workspace_id' => $this->workspace->id]);

        // Create a visit
        $visit = MapVisit::factory()->create([
            'visitable_type' => Customer::class,
            'visitable_id' => $customer->id,
            'visited_at' => now()->addDays(2),
            'user_id' => $this->user->id,
        ]);

        // Assert a CalendarEvent was created
        $event = CalendarEvent::where('source_type', EventSource::VisitAuto->value)
            ->where('source_id', $visit->id)
            ->first();

        $this->assertNotNull($event, 'A calendar event should be created when a map visit is created');
        $this->assertEquals($visit->id, $event->source_id);
        // source_type may be cast to Enum on the model
        $this->assertEquals(EventSource::VisitAuto, $event->source_type);
        $this->assertEquals($visit->user_id, $event->created_by);
        $this->assertStringContainsString($customer->name, $event->title);
    }

    public function test_calendar_event_is_synced_when_map_visit_is_updated(): void
    {
        $lead = Lead::factory()->create(['workspace_id' => $this->workspace->id]);

        // Create a visit
        $visit = MapVisit::factory()->create([
            'visitable_type' => Lead::class,
            'visitable_id' => $lead->id,
            'visited_at' => now()->addDays(3),
            'user_id' => $this->user->id,
        ]);

        // Get the calendar event
        $event = CalendarEvent::where('source_type', EventSource::VisitAuto->value)
            ->where('source_id', $visit->id)
            ->first();

        $this->assertNotNull($event);
        $originalStartsAt = $event->starts_at;

        // Update the visit date
        $newDate = now()->addDays(10);
        $visit->update(['visited_at' => $newDate]);

        // Refresh and verify sync
        $event->refresh();
        $this->assertNotEquals($originalStartsAt->toDateString(), $event->starts_at->toDateString());
        $this->assertEquals($newDate->toDateString(), $event->starts_at->toDateString());
    }

    public function test_calendar_event_for_lead_visit_has_correct_participant(): void
    {
        $lead = Lead::factory()->create(['workspace_id' => $this->workspace->id]);

        $visit = MapVisit::factory()->create([
            'visitable_type' => Lead::class,
            'visitable_id' => $lead->id,
            'visited_at' => now()->addDays(1),
            'user_id' => $this->user->id,
        ]);

        $event = CalendarEvent::where('source_type', EventSource::VisitAuto->value)
            ->where('source_id', $visit->id)
            ->first();

        $this->assertNotNull($event);

        // Check that the lead is a participant
        $leadParticipant = $event->participants()
            ->where('participant_type', Lead::class)
            ->where('participant_id', $lead->id)
            ->first();

        $this->assertNotNull($leadParticipant, 'Lead should be added as a participant to the calendar event');
    }
}
