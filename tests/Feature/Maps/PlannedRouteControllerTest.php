<?php

namespace Tests\Feature\Maps;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Src\Domain\Maps\Entities\PlannedRoute;
use Src\Domain\Maps\Entities\PlannedRouteStop;
use Src\Domain\Users\Entities\User;
use Tests\TestCase;

class PlannedRouteControllerTest extends TestCase
{
    use RefreshDatabase;

    private User $user;
    private int $workspaceId;

    protected function setUp(): void
    {
        parent::setUp();

        $country = \Src\Domain\Country\Entities\Country::factory()->create([
            'id' => 1, 'code' => 'DE', 'name' => 'Germany',
        ]);

        $workspace = \Src\Domain\Workspace\Entities\Workspace::factory()->create([
            'id' => 1,
            'name' => 'Test Workspace',
            'country_id' => $country->id,
        ]);

        $this->workspaceId = $workspace->id;

        $this->user = User::factory()->create();
        $this->user->workspaces()->attach($workspace);
        $this->user->update(['active_workspace_id' => $workspace->id]);
    }

    /** @test */
    public function user_can_store_a_planned_route(): void
    {
        $customer = \Src\Domain\Customers\Entities\Customer::factory()->create([
            'workspace_id' => $this->workspaceId,
        ]);

        $response = $this->actingAs($this->user)->postJson('/maps/routes', [
            'name' => 'My Test Route',
            'starting_address' => 'Munich, Germany',
            'starting_lat' => 48.1351,
            'starting_lng' => 11.5820,
            'total_distance_meters' => 150000,
            'total_duration_seconds' => 5400,
            'optimized' => true,
            'stops' => [
                [
                    'stoppable_type' => 'customer',
                    'stoppable_id' => $customer->id,
                    'order' => 0,
                    'name' => $customer->name ?? 'Test Customer',
                    'address' => '123 Main St, Munich',
                    'lat' => 48.1371,
                    'lng' => 11.5761,
                    'leg_distance_meters' => 5000,
                    'leg_duration_seconds' => 600,
                ],
            ],
        ]);

        $response->assertStatus(201);
        $response->assertJsonPath('route.name', 'My Test Route');

        $this->assertDatabaseHas('planned_routes', [
            'user_id' => $this->user->id,
            'workspace_id' => $this->workspaceId,
            'name' => 'My Test Route',
            'optimized' => true,
        ]);

        $this->assertDatabaseHas('planned_route_stops', [
            'stoppable_type' => 'customer',
            'stoppable_id' => $customer->id,
            'order' => 0,
        ]);
    }

    /** @test */
    public function user_can_list_their_routes(): void
    {
        // Create routes for this user
        $route1 = PlannedRoute::create([
            'user_id' => $this->user->id,
            'workspace_id' => $this->workspaceId,
            'name' => 'Route A',
        ]);
        $route2 = PlannedRoute::create([
            'user_id' => $this->user->id,
            'workspace_id' => $this->workspaceId,
            'name' => 'Route B',
        ]);

        // Create a route for another user (should NOT appear)
        $otherUser = User::factory()->create();
        $otherUser->update(['active_workspace_id' => $this->workspaceId]);
        PlannedRoute::create([
            'user_id' => $otherUser->id,
            'workspace_id' => $this->workspaceId,
            'name' => 'Other User Route',
        ]);

        $response = $this->actingAs($this->user)->getJson('/maps/routes');

        $response->assertOk();
        $response->assertJsonCount(2, 'routes');
    }

    /** @test */
    public function user_can_show_a_route_with_stops(): void
    {
        $route = PlannedRoute::create([
            'user_id' => $this->user->id,
            'workspace_id' => $this->workspaceId,
            'name' => 'Detailed Route',
        ]);

        PlannedRouteStop::create([
            'planned_route_id' => $route->id,
            'stoppable_type' => 'customer',
            'stoppable_id' => 1,
            'order' => 0,
            'name' => 'Stop 1',
            'lat' => 48.0,
            'lng' => 11.0,
        ]);

        $response = $this->actingAs($this->user)->getJson("/maps/routes/{$route->id}");

        $response->assertOk();
        $response->assertJsonPath('route.name', 'Detailed Route');
        $response->assertJsonCount(1, 'route.stops');
    }

    /** @test */
    public function user_can_update_a_route(): void
    {
        $route = PlannedRoute::create([
            'user_id' => $this->user->id,
            'workspace_id' => $this->workspaceId,
            'name' => 'Old Name',
        ]);

        $response = $this->actingAs($this->user)->putJson("/maps/routes/{$route->id}", [
            'name' => 'Updated Name',
            'stops' => [
                [
                    'stoppable_type' => 'customer',
                    'stoppable_id' => 1,
                    'order' => 0,
                    'name' => 'Keep Stop',
                ],
            ],
        ]);

        $response->assertOk();

        $this->assertDatabaseHas('planned_routes', [
            'id' => $route->id,
            'name' => 'Updated Name',
        ]);
    }

    /** @test */
    public function user_can_delete_a_route(): void
    {
        $route = PlannedRoute::create([
            'user_id' => $this->user->id,
            'workspace_id' => $this->workspaceId,
            'name' => 'To Delete',
        ]);

        PlannedRouteStop::create([
            'planned_route_id' => $route->id,
            'stoppable_type' => 'customer',
            'stoppable_id' => 1,
            'order' => 0,
        ]);

        $response = $this->actingAs($this->user)->deleteJson("/maps/routes/{$route->id}");

        $response->assertOk();
        $this->assertDatabaseMissing('planned_routes', ['id' => $route->id]);
        $this->assertDatabaseMissing('planned_route_stops', ['planned_route_id' => $route->id]);
    }

    /** @test */
    public function user_cannot_access_another_users_route(): void
    {
        $otherUser = User::factory()->create();
        $route = PlannedRoute::create([
            'user_id' => $otherUser->id,
            'workspace_id' => $this->workspaceId,
            'name' => 'Not Mine',
        ]);

        // Controller scopes by user_id, so another user's route returns 404 (not 403)
        $response = $this->actingAs($this->user)->getJson("/maps/routes/{$route->id}");
        $response->assertNotFound();

        $response = $this->actingAs($this->user)->deleteJson("/maps/routes/{$route->id}");
        $response->assertNotFound();
    }

    /** @test */
    public function unauthenticated_user_cannot_access_routes(): void
    {
        $response = $this->getJson('/maps/routes');
        $response->assertUnauthorized();
    }
}
