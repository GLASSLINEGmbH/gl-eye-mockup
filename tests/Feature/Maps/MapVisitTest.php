<?php

namespace Tests\Feature\Maps;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Src\Domain\Country\Entities\Country;
use Src\Domain\Currency\Entities\Currency;
use Src\Domain\Customers\Entities\Customer;
use Src\Domain\Customers\Entities\Industry;
use Src\Domain\Maps\Entities\MapVisit;
use Src\Domain\Users\Entities\User;
use Src\Domain\Workspace\Entities\Workspace;
use Tests\TestCase;

class MapVisitTest extends TestCase
{
    use RefreshDatabase;

    protected Workspace $workspace;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $currency = Currency::create([
            'code' => 'EUR',
            'name' => 'Euro',
            'symbol' => '€',
        ]);

        $country = Country::create([
            'code' => 'DE',
            'name' => 'Germany',
            'currency_id' => $currency->id,
            'is_active' => true,
        ]);

        $this->workspace = Workspace::create([
            'name' => 'Germany Workspace',
            'slug' => 'germany',
            'country_id' => $country->id,
            'is_active' => true,
        ]);

        $this->user = User::factory()->create();
        $this->user->workspaces()->attach($this->workspace);
        $this->user->setActiveWorkspace($this->workspace->id);
    }

    public function test_can_create_visit_with_new_fields(): void
    {
        $this->actingAs($this->user);

        $customer = Customer::factory()->create([
            'workspace_id' => $this->workspace->id,
            'country_id' => $this->workspace->country_id,
        ]);

        $industry = Industry::create(['name' => 'Test Industry', 'code' => 'TEST', 'active' => true]);

        $payload = [
            'visited_at' => now()->startOfMinute()->toIso8601String(),
            'visited_until' => now()->addHours(2)->startOfMinute()->toIso8601String(),
            'visit_type' => 'on_site_visit',
            'protocol' => 'This is a test protocol.',
            'external_participants' => 'John Doe, Jane Smith',
            'participants' => [$this->user->id],
            'industry_id' => $industry->id,
            'box_given' => true,
            'box_types' => ['sample', 'catalog'],
        ];

        $response = $this->postJson(route('maps.customer.visit', $customer->id), $payload);

        $response->assertStatus(200);

        $this->assertDatabaseHas('map_visits', [
            'visitable_id' => $customer->id,
            'visitable_type' => Customer::class,
            'user_id' => $this->user->id,
            'protocol' => 'This is a test protocol.',
            'external_participants' => 'John Doe, Jane Smith',
            'industry_id' => $industry->id,
            'visit_type' => 'on_site_visit',
            'box_given' => true,
            'visited_at' => now()->startOfMinute()->toDateTimeString(),
            'visited_until' => now()->addHours(2)->startOfMinute()->toDateTimeString(),
        ]);

        // Check box_types JSON array
        $visit = MapVisit::where('visitable_id', $customer->id)->first();
        $this->assertEquals(['sample', 'catalog'], $visit->box_types);
        $this->assertNotNull($visit->visited_until);

        $this->assertDatabaseHas('map_visit_participants', [
            'user_id' => $this->user->id,
        ]);
    }

    public function test_can_update_visit_with_new_fields(): void
    {
        $this->actingAs($this->user);

        $customer = Customer::factory()->create([
            'workspace_id' => $this->workspace->id,
            'country_id' => $this->workspace->country_id,
        ]);

        $industry = Industry::create(['name' => 'Test Industry', 'code' => 'TEST', 'active' => true]);
        $otherIndustry = Industry::create(['name' => 'Other Industry', 'code' => 'OTHER', 'active' => true]);

        $visit = MapVisit::factory()->create([
            'user_id' => $this->user->id,
            'visitable_id' => $customer->id,
            'visitable_type' => Customer::class,
            'industry_id' => $industry->id,
            'protocol' => 'Original protocol',
            'external_participants' => 'Original participants',
            'box_types' => ['sample'],
        ]);

        $payload = [
            'visited_at' => now()->startOfMinute()->toIso8601String(),
            'visited_until' => now()->addHours(1)->startOfMinute()->toIso8601String(),
            'visit_type' => 'online_meeting',
            'protocol' => 'Updated protocol text.',
            'external_participants' => 'Updated external participants',
            'participants' => [$this->user->id],
            'industry_id' => $otherIndustry->id,
            'box_given' => true,
            'box_types' => ['catalog', 'marketing'],
        ];

        $response = $this->patchJson(route('maps.visit.update', $visit->id), $payload);

        $response->assertStatus(200);

        $this->assertDatabaseHas('map_visits', [
            'id' => $visit->id,
            'protocol' => 'Updated protocol text.',
            'external_participants' => 'Updated external participants',
            'industry_id' => $otherIndustry->id,
            'visit_type' => 'online_meeting',
            'box_given' => true,
            'visited_until' => now()->addHours(1)->startOfMinute()->toDateTimeString(),
        ]);

        // Check box_types JSON array was updated
        $visit->refresh();
        $this->assertEquals(['catalog', 'marketing'], $visit->box_types);

        $this->assertDatabaseHas('map_visit_participants', [
            'map_visit_id' => $visit->id,
            'user_id' => $this->user->id,
        ]);
    }

    public function test_validation_fails_on_invalid_data(): void
    {
        $this->actingAs($this->user);

        $customer = Customer::factory()->create([
            'workspace_id' => $this->workspace->id,
            'country_id' => $this->workspace->country_id,
        ]);

        $payload = [
            'visited_at' => now()->toIso8601String(),
            'visit_type' => 'invalid_type', // Invalid enum
            'industry_id' => 99999, // Non-existent industry
            'participants' => ['invalid'], // Invalid user ID
        ];

        $response = $this->postJson(route('maps.customer.visit', $customer->id), $payload);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['visit_type', 'industry_id', 'participants.0']);
    }

    public function test_visited_until_must_be_after_or_equal_to_visited_at(): void
    {
        $this->actingAs($this->user);

        $customer = Customer::factory()->create([
            'workspace_id' => $this->workspace->id,
            'country_id' => $this->workspace->country_id,
        ]);

        $payload = [
            'visited_at' => now()->toIso8601String(),
            'visited_until' => now()->subHour()->toIso8601String(),
            'visit_type' => 'on_site_visit',
        ];

        $response = $this->postJson(route('maps.customer.visit', $customer->id), $payload);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['visited_until']);
    }

    public function test_can_clear_visited_until(): void
    {
        $this->actingAs($this->user);

        $customer = Customer::factory()->create([
            'workspace_id' => $this->workspace->id,
            'country_id' => $this->workspace->country_id,
        ]);

        $visit = MapVisit::factory()->create([
            'user_id' => $this->user->id,
            'visitable_id' => $customer->id,
            'visitable_type' => Customer::class,
            'visited_at' => now(),
            'visited_until' => now()->addHour(),
        ]);

        $this->assertNotNull($visit->visited_until);

        $payload = [
            'visited_at' => $visit->visited_at->toIso8601String(),
            'visited_until' => null,
            'visit_type' => 'other',
            'box_given' => false,
        ];

        $response = $this->patchJson(route('maps.visit.update', $visit->id), $payload);

        $response->assertStatus(200);

        $visit->refresh();
        $this->assertNull($visit->visited_until);
    }

    public function test_can_list_visits(): void
    {
        $this->actingAs($this->user);

        $customer = Customer::factory()->create([
            'workspace_id' => $this->workspace->id,
            'country_id' => $this->workspace->country_id,
        ]);

        $industry = Industry::create(['name' => 'Test Industry', 'code' => 'TEST', 'active' => true]);

        // Create some visits
        MapVisit::factory()->count(3)->create([
            'user_id' => $this->user->id,
            'visitable_id' => $customer->id,
            'visitable_type' => Customer::class,
            'industry_id' => $industry->id,
            'visited_at' => now(),
        ]);

        $response = $this->getJson(route('maps.customer.history', $customer->id));

        $response->assertStatus(200)
            ->assertJsonStructure([
                'stats' => ['weekly', 'monthly', 'average', 'total'],
                'recentVisits' => [
                    '*' => ['id', 'visited_at', 'visited_until', 'user', 'protocol', 'participants', 'industry', 'type'],
                ],
            ]);
    }

    public function test_admin_can_delete_visit(): void
    {
        $admin = User::factory()->create();
        $admin->workspaces()->attach($this->workspace);
        $admin->setActiveWorkspace($this->workspace->id);

        $adminRole = \Src\Domain\Authorization\Entities\Role::create(['name' => 'Admin', 'is_system' => true]);
        $permission = \Src\Domain\Authorization\Entities\Permission::create(['resource' => 'maps', 'action' => 'delete']);
        $adminRole->permissionAssignments()->create(['permission_id' => $permission->id, 'assignable_type' => 'role', 'granted' => true]);
        $admin->roles()->attach($adminRole);

        $this->actingAs($admin);

        $customer = Customer::factory()->create([
            'workspace_id' => $this->workspace->id,
            'country_id' => $this->workspace->country_id,
        ]);

        $visit = MapVisit::factory()->create([
            'user_id' => $admin->id,
            'visitable_id' => $customer->id,
            'visitable_type' => Customer::class,
            'visited_at' => now()->subDay(),
        ]);

        // Ensure map data is synced initially
        $customer->refresh();
        $this->assertTrue($customer->mapData->map_visited);

        $response = $this->deleteJson(route('maps.visit.destroy', $visit->id));

        $response->assertStatus(200)
            ->assertJson(['success' => true]);

        $this->assertDatabaseMissing('map_visits', ['id' => $visit->id]);

        // Verify map data is updated (no more visits)
        $customer->refresh();
        $this->assertFalse($customer->mapData->map_visited);
        $this->assertNull($customer->mapData->map_last_visited_at);
    }

    public function test_non_admin_cannot_delete_visit(): void
    {
        $this->actingAs($this->user); // Regular user from setUp

        $customer = Customer::factory()->create([
            'workspace_id' => $this->workspace->id,
            'country_id' => $this->workspace->country_id,
        ]);

        $visit = MapVisit::factory()->create([
            'user_id' => $this->user->id,
            'visitable_id' => $customer->id,
            'visitable_type' => Customer::class,
        ]);

        $response = $this->deleteJson(route('maps.visit.destroy', $visit->id));

        $response->assertStatus(403);
        $this->assertDatabaseHas('map_visits', ['id' => $visit->id]);
    }
}
