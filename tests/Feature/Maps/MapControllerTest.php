<?php

namespace Tests\Feature\Maps;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Src\Domain\Customers\Entities\Customer;
use Src\Domain\Customers\Entities\Industry;
use Src\Domain\Offer\Entities\Offer;
use Src\Domain\Users\Entities\User;
use Tests\TestCase;

class MapControllerTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private Customer $customer;

    private Customer $customerOutside;

    protected function setUp(): void
    {
        parent::setUp();

        // Create country (needed for workspace)
        $country = \Src\Domain\Country\Entities\Country::factory()->create(['id' => 1, 'code' => 'DE', 'name' => 'Germany']);

        // Create workspace and user
        $workspace = \Src\Domain\Workspace\Entities\Workspace::factory()->create([
            'id' => 1,
            'name' => 'Test Workspace',
            'country_id' => $country->id,
        ]);

        $this->user = User::factory()->create();

        // Attach user to workspace and set active
        $this->user->workspaces()->attach($workspace);
        $this->user->setActiveWorkspace($workspace->id);

        // Create an industry
        Industry::factory()->create(['name' => 'Construction', 'active' => true]);

        // Customer in workspace with map data
        $this->customer = Customer::factory()->create([
            'workspace_id' => 1,
            'name' => 'In Viewport Customer',
            'country_id' => $country->id,
        ]);

        DB::table('customer_map_data')->insert([
            'customer_id' => $this->customer->id,
            'latitude' => 52.5200,
            'longitude' => 13.4050,
            'map_visited' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        \Src\Domain\Customers\Entities\CustomerAssignment::create([
            'customer_id' => $this->customer->id,
            'assigned_user_id' => $this->user->id,
        ]);

        // Customer outside viewport/workspace
        $this->customerOutside = Customer::factory()->create([
            'workspace_id' => 1,
            'name' => 'Outside Viewport Customer',
            'country_id' => $country->id,
        ]);

        DB::table('customer_map_data')->insert([
            'customer_id' => $this->customerOutside->id,
            'latitude' => 40.7128, // NYC
            'longitude' => -74.0060,
            'map_visited' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function test_can_load_map_index_data(): void
    {
        $response = $this->actingAs($this->user)
            ->get(route('maps.index'));

        $response->assertOk()
            ->assertInertia(fn ($page) => $page
                ->component('Maps/Index')
                ->has('mapData')
                ->has('filters')
                ->has('industries')
                ->has('users')
            );
    }

    public function test_load_map_data_returns_all_points_without_filters(): void
    {
        // Make user admin so all points are returned (no restriction)
        $adminRole = \Src\Domain\Authorization\Entities\Role::firstOrCreate(['name' => 'Admin']);
        $this->user->roles()->attach($adminRole);

        // loadMapData now returns ALL points (no server-side filtering)
        $response = $this->actingAs($this->user)
            ->getJson(route('maps.load-data', [
                'limit' => 100000,
            ]));

        $response->assertOk()
            ->assertJsonStructure([
                'mapData' => [
                    'customers',
                    'leads',
                ],
            ])
            // Both customers should be returned (Berlin + NYC) since admin sees all
            ->assertJsonCount(2, 'mapData.customers');
    }

    public function test_load_map_data_includes_search_fields(): void
    {
        $response = $this->actingAs($this->user)
            ->getJson(route('maps.load-data'));

        $response->assertOk();

        $customers = $response->json('mapData.customers');
        $found = collect($customers)->firstWhere('id', $this->customer->id);

        $this->assertNotNull($found, 'Customer should be in response');
        $this->assertEquals($this->customer->name, $found['name']);
    }

    public function test_non_admin_only_sees_assigned_customers(): void
    {
        // The user has no admin role by default, so restriction applies
        // The second customer (customerOutside) has no assignment to this user
        $response = $this->actingAs($this->user)
            ->getJson(route('maps.load-data'));

        $response->assertOk();

        $customerIds = collect($response->json('mapData.customers'))->pluck('id')->toArray();

        $this->assertContains($this->customer->id, $customerIds, 'Assigned customer should be visible');
        $this->assertNotContains($this->customerOutside->id, $customerIds, 'Unassigned customer should be hidden for non-admin');
    }

    public function test_can_update_customer_map_fields(): void
    {
        $response = $this->actingAs($this->user)
            ->patchJson(route('maps.customer.update', $this->customer->id), [
                'map_visited' => true,
                'map_notes' => 'Visited today',
            ]);

        $response->assertOk()
            ->assertJson([
                'id' => $this->customer->id,
                'map_visited' => true,
                'map_notes' => 'Visited today',
            ]);

        $this->assertDatabaseHas('customer_map_data', [
            'customer_id' => $this->customer->id,
            'map_visited' => true,
            'map_notes' => 'Visited today',
        ]);
    }

    public function test_can_get_customer_offers(): void
    {
        // Setup usage of Offer Service mock or real DB check
        $offer = Offer::factory()->create([
            'customer_id' => $this->customer->id,
            'workspace_id' => 1,
            'user_id' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)
            ->getJson(route('maps.customer.offers', $this->customer->id));

        $response->assertOk()
            ->assertJsonStructure([
                'offers' => [
                    '*' => [
                        'id',
                        'offer_no',
                        'title',
                        'status',
                        'total',
                        'created_at',
                        'user_name',
                    ],
                ],
                'total',
            ]);

        $this->assertEquals($offer->offer_no, $response->json('offers.0.offer_no'));
    }

    public function test_can_get_point_details(): void
    {
        $response = $this->actingAs($this->user)
            ->getJson(route('maps.point-details', ['id' => $this->customer->id, 'type' => 'customer']));

        $response->assertOk()
            ->assertJson([
                'id' => $this->customer->id,
                'name' => $this->customer->name,
                'type' => 'customer',
            ]);
    }
}
