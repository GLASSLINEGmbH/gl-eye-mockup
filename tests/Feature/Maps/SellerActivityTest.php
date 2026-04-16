<?php

namespace Tests\Feature\Maps;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Src\Domain\Authorization\Entities\Role;
use Src\Domain\Customers\Entities\Customer;
use Src\Domain\Maps\Entities\MapVisit;
use Src\Domain\Maps\Enums\VisitType;
use Src\Domain\Users\Entities\User;
use Src\Domain\Workspace\Entities\Workspace;
use Tests\TestCase;

class SellerActivityTest extends TestCase
{
    use RefreshDatabase;
    use WithFaker;

    /** @test */
    public function it_returns_activity_stats_for_authenticated_user()
    {
        $workspace = Workspace::factory()->create();
        $user = User::factory()->create();
        $user->workspaces()->attach($workspace);
        $user->setActiveWorkspaceId($workspace->id);

        $this->actingAs($user);

        // Create some visits for this user
        MapVisit::factory()->count(3)->create([
            'user_id' => $user->id,
            'visitable_type' => Customer::class,
            'visitable_id' => Customer::factory()->create(['workspace_id' => $workspace->id])->id,
            'visited_at' => now(),
        ]);

        // Create a visit for another user
        MapVisit::factory()->create([
            'user_id' => User::factory()->create()->id,
            'visitable_type' => Customer::class,
            'visitable_id' => Customer::factory()->create(['workspace_id' => $workspace->id])->id,
        ]);

        $response = $this->getJson(route('maps.my-activity'));

        $response->assertOk()
            ->assertJsonStructure([
                'stats' => [
                    'total_visits',
                    'weekly_visits',
                    'monthly_visits',
                    'unique_customers',
                    'unique_leads',
                ],
                'recent_visits',
                'visit_types_breakdown',
                'top_customers',
                'top_leads',
            ]);

        $this->assertEquals(3, $response->json('stats.total_visits'));
    }

    /** @test */
    public function it_returns_recent_visits_in_descending_order()
    {
        $workspace = Workspace::factory()->create();
        $user = User::factory()->create();
        $user->workspaces()->attach($workspace);
        $user->setActiveWorkspaceId($workspace->id);

        $this->actingAs($user);

        $customer = Customer::factory()->create(['workspace_id' => $workspace->id]);

        $visit1 = MapVisit::factory()->create([
            'user_id' => $user->id,
            'visitable_type' => Customer::class,
            'visitable_id' => $customer->id,
            'visited_at' => now()->subDays(2),
        ]);

        $visit2 = MapVisit::factory()->create([
            'user_id' => $user->id,
            'visitable_type' => Customer::class,
            'visitable_id' => $customer->id,
            'visited_at' => now(),
        ]);

        $response = $this->getJson(route('maps.my-activity'));

        $response->assertOk();
        $recentVisits = $response->json('recent_visits');

        $this->assertCount(2, $recentVisits);
        $this->assertEquals($visit2->id, $recentVisits[0]['id']);
        $this->assertEquals($visit1->id, $recentVisits[1]['id']);
    }

    /** @test */
    public function it_correctly_aggregates_visit_types()
    {
        $workspace = Workspace::factory()->create();
        $user = User::factory()->create();
        $user->workspaces()->attach($workspace);
        $user->setActiveWorkspaceId($workspace->id);
        $user->refresh(); // Refresh to reload the preference relationship

        // Debug: Ensure workspace is correctly set
        $this->assertEquals($workspace->id, $user->current_workspace_id, 'Workspace ID should be set correctly');

        $this->actingAs($user);

        $customer = Customer::factory()->create(['workspace_id' => $workspace->id]);

        MapVisit::factory()->create([
            'user_id' => $user->id,
            'visitable_type' => Customer::class,
            'visitable_id' => $customer->id,
            'visit_type' => VisitType::OnSiteVisit,
            'visited_at' => now(),
        ]);

        MapVisit::factory()->count(2)->create([
            'user_id' => $user->id,
            'visitable_type' => Customer::class,
            'visitable_id' => $customer->id,
            'visit_type' => VisitType::Telephone,
            'visited_at' => now(),
        ]);

        // Debug: Verify visits were created correctly
        $this->assertEquals(3, MapVisit::where('user_id', $user->id)->count(), 'Should have 3 visits total');
        $this->assertEquals(3, MapVisit::where('visitable_id', $customer->id)->count(), 'All 3 visits should be for the same customer');

        $response = $this->getJson(route('maps.my-activity'));

        $response->assertOk();
        $breakdown = collect($response->json('visit_types_breakdown'));

        $phoneStats = $breakdown->firstWhere('type', VisitType::Telephone->value);
        $siteStats = $breakdown->firstWhere('type', VisitType::OnSiteVisit->value);

        $this->assertNotNull($phoneStats, 'Phone stats should not be null. Breakdown: '.json_encode($breakdown->toArray()));
        $this->assertNotNull($siteStats, 'Site stats should not be null. Breakdown: '.json_encode($breakdown->toArray()));
        $this->assertEquals(2, $phoneStats['count']);
        $this->assertEquals(1, $siteStats['count']);
    }

    /** @test */
    public function it_can_fetch_activity_stats_for_another_user()
    {
        $workspace = Workspace::factory()->create();

        $adminRole = Role::firstOrCreate(['name' => 'Admin']);
        $sellerRole = Role::firstOrCreate(['name' => 'Sales Representative']);

        $admin = User::factory()->create();
        $admin->workspaces()->attach($workspace);
        $admin->roles()->attach($adminRole);
        $admin->setActiveWorkspaceId($workspace->id);

        $seller = User::factory()->create();
        $seller->workspaces()->attach($workspace);
        $seller->roles()->attach($sellerRole);
        $seller->setActiveWorkspaceId($workspace->id);

        $this->actingAs($admin);

        // Create visits for the seller
        MapVisit::factory()->count(2)->create([
            'user_id' => $seller->id,
            'visitable_type' => Customer::class,
            'visitable_id' => Customer::factory()->create(['workspace_id' => $workspace->id])->id,
            'visited_at' => now(),
        ]);

        // Request specific activity for the seller
        $response = $this->getJson(route('maps.my-activity', ['userId' => $seller->id]));

        $response->assertOk();
        $this->assertEquals(2, $response->json('stats.total_visits'));
    }
}
