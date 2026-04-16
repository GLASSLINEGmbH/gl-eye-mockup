<?php

declare(strict_types=1);

namespace Tests\Feature\Users;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\DB;
use Mockery;
use Mockery\MockInterface;
use Src\Domain\Authorization\Contracts\PermissionResolverInterface;
use Src\Domain\Users\Entities\User;
use Src\Domain\Workspace\Entities\Workspace;
use Tests\TestCase;

class InviteUserTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    private User $user;

    private Workspace $workspace;

    protected function setUp(): void
    {
        parent::setUp();

        // Seed currencies
        DB::table('currencies')->insertOrIgnore([
            ['id' => 1, 'code' => 'EUR', 'name' => 'Euro', 'symbol' => '€'],
        ]);

        // Seed countries
        DB::table('countries')->insertOrIgnore([
            ['id' => 1, 'name' => 'Deutschland', 'code' => 'DE', 'currency_id' => 1],
            ['id' => 2, 'name' => 'Frankreich', 'code' => 'FR', 'currency_id' => 1],
            ['id' => 3, 'name' => 'Italien', 'code' => 'IT', 'currency_id' => 1],
            ['id' => 4, 'name' => 'Belgien', 'code' => 'BE', 'currency_id' => 1],
        ]);

        // Seed regions — Germany has 3 sub-regions, others have 1 each
        DB::table('regions')->insertOrIgnore([
            ['id' => 1, 'name' => 'Nord', 'country_id' => 1],
            ['id' => 2, 'name' => 'Ost', 'country_id' => 1],
            ['id' => 3, 'name' => 'West', 'country_id' => 1],
            ['id' => 4, 'name' => 'Frankreich', 'country_id' => 2],
            ['id' => 5, 'name' => 'Italien', 'country_id' => 3],
            ['id' => 6, 'name' => 'Belgien', 'country_id' => 4],
        ]);

        // Create workspace for Germany (country_id=1) and France (country_id=2)
        $this->workspace = Workspace::factory()->create([
            'country_id' => 1,
            'name' => 'Deutschland',
        ]);

        // Create user and link to workspace
        $this->user = User::factory()->create();
        $this->user->workspaces()->attach($this->workspace);
        $this->user->setActiveWorkspaceId($this->workspace->id);
        $this->user->refresh();

        // Mock permission resolver
        $this->instance(
            PermissionResolverInterface::class,
            Mockery::mock(PermissionResolverInterface::class, function (MockInterface $mock) {
                $mock->shouldReceive('resolve')->andReturn(true);
                $mock->shouldReceive('getAllPermissionsForUser')->andReturn([]);
            })
        );

        // Create 'user' role
        \Src\Domain\Authorization\Entities\Role::create([
            'name' => 'user',
            'display_name' => 'User',
            'description' => 'Basic user role',
        ]);
    }

    public function test_invite_page_returns_only_workspace_backed_regions(): void
    {
        // Only Germany workspace exists, so only German regions (3) should be returned
        $response = $this->actingAs($this->user)->get(route('users.invite'));

        $response->assertStatus(200);
        $response->assertInertia(
            fn ($page) => $page
                ->component('Users/Invite')
                ->has('availableRegions', 3) // Only Germany's 3 regions
        );
    }

    public function test_invite_page_returns_only_workspace_backed_countries(): void
    {
        // Only Germany workspace exists, so only 1 country should be returned
        $response = $this->actingAs($this->user)->get(route('users.invite'));

        $response->assertStatus(200);
        $response->assertInertia(
            fn ($page) => $page
                ->component('Users/Invite')
                ->has('availableCountries', 1) // Only Deutschland
                ->where('availableCountries.0.code', 'DE')
        );
    }

    public function test_invite_page_regions_grow_when_workspace_added(): void
    {
        // Add a France workspace — now we should get 3 (DE) + 1 (FR) = 4 regions
        Workspace::factory()->create([
            'country_id' => 2,
            'name' => 'Frankreich',
        ]);

        $response = $this->actingAs($this->user)->get(route('users.invite'));

        $response->assertStatus(200);
        $response->assertInertia(
            fn ($page) => $page
                ->component('Users/Invite')
                ->has('availableRegions', 4) // 3 German + 1 French
                ->has('availableCountries', 2) // DE + FR
        );
    }

    public function test_invite_page_excludes_countries_without_workspaces(): void
    {
        // Italy (id=3) and Belgium (id=4) have no workspaces, so their regions should not appear
        $response = $this->actingAs($this->user)->get(route('users.invite'));

        $response->assertStatus(200);
        $response->assertInertia(function ($page) {
            $page->component('Users/Invite');

            // Get the actual regions
            $regions = $page->toArray()['props']['availableRegions'];
            $regionNames = array_column($regions, 'name');

            // Italian and Belgian regions should NOT be present
            $this->assertNotContains('Italien', $regionNames);
            $this->assertNotContains('Belgien', $regionNames);

            // German regions SHOULD be present
            $this->assertContains('Nord', $regionNames);
            $this->assertContains('Ost', $regionNames);
            $this->assertContains('West', $regionNames);
        });
    }

    public function test_invite_page_workspace_data_includes_country_id(): void
    {
        $response = $this->actingAs($this->user)->get(route('users.invite'));

        $response->assertStatus(200);
        $response->assertInertia(function ($page) {
            $page->component('Users/Invite');

            $workspaces = $page->toArray()['props']['availableWorkspaces'];
            $this->assertNotEmpty($workspaces);

            // Each workspace should have a country_id field
            foreach ($workspaces as $ws) {
                $this->assertArrayHasKey('country_id', $ws);
                $this->assertIsInt($ws['country_id']);
            }
        });
    }

    public function test_can_send_invitation_with_territories(): void
    {
        $response = $this->actingAs($this->user)->post(route('invitations.store'), [
            'name' => 'Invited',
            'last_name' => 'User',
            'email' => 'invited@example.com',
            'password' => 'Password123',
            'password_confirmation' => 'Password123',
            'roles' => ['user'],
            'workspace_ids' => [$this->workspace->id],
            'territory_ids' => [1, 2], // Nord, Ost
            'lang' => 'en',
        ]);

        $response->assertStatus(302); // Redirects after success

        $this->assertDatabaseHas('invitations', [
            'email' => 'invited@example.com',
        ]);

        $invitation = \Src\Domain\Users\Entities\Invitation::where('email', 'invited@example.com')->first();
        $this->assertNotNull($invitation);

        $payload = $invitation->payload;
        $this->assertEquals([1, 2], $payload['territory_ids'] ?? []);
    }

    public function test_user_show_returns_only_workspace_backed_regions(): void
    {
        $testUser = User::factory()->create();
        $testUser->workspaces()->attach($this->workspace);

        $response = $this->actingAs($this->user)->get(route('users.show', $testUser->id));

        $response->assertStatus(200);
        $response->assertInertia(function ($page) {
            $page->component('Users/Show');

            $regions = $page->toArray()['props']['availableRegions'];
            // Only 3 German regions should be present (only DE workspace exists)
            $this->assertCount(3, $regions);
        });
    }

    public function test_user_show_workspace_data_includes_country_id(): void
    {
        $testUser = User::factory()->create();
        $testUser->workspaces()->attach($this->workspace);

        $response = $this->actingAs($this->user)->get(route('users.show', $testUser->id));

        $response->assertStatus(200);
        $response->assertInertia(function ($page) {
            $page->component('Users/Show');

            $workspaces = $page->toArray()['props']['availableWorkspaces'];
            foreach ($workspaces as $ws) {
                $this->assertArrayHasKey('country_id', $ws);
            }
        });
    }
}
