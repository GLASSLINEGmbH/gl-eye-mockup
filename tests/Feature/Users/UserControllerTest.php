<?php

declare(strict_types=1);

namespace Tests\Feature\Users;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Mockery;
use Mockery\MockInterface;
use Src\Domain\Authorization\Contracts\PermissionResolverInterface;
use Src\Domain\Users\Entities\User;
use Src\Domain\Workspace\Entities\Workspace;
use Tests\TestCase;

class UserControllerTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    private User $user;

    private Workspace $workspace;

    protected function setUp(): void
    {
        parent::setUp();

        // Create test workspace and user
        $this->workspace = Workspace::factory()->create();
        $this->user = User::factory()->create();

        // Link user to workspace
        $this->user->workspaces()->attach($this->workspace);

        // Set as active workspace
        $this->user->setActiveWorkspace($this->workspace->id);

        // Mock permission resolver to always return true
        $this->instance(
            PermissionResolverInterface::class,
            Mockery::mock(PermissionResolverInterface::class, function (MockInterface $mock) {
                $mock->shouldReceive('resolve')->andReturn(true);
                $mock->shouldReceive('getAllPermissionsForUser')->andReturn([]);
            })
        );

        // Create 'user' role for tests
        \Src\Domain\Authorization\Entities\Role::create([
            'name' => 'user',
            'display_name' => 'User',
            'description' => 'Basic user role',
        ]);
    }

    public function test_can_list_users(): void
    {
        // Create additional test users
        User::factory()->count(3)->create()->each(function ($user) {
            $user->workspaces()->attach($this->workspace);
        });

        $response = $this->actingAs($this->user)->get(route('users.index'));

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page
            ->component('Users/Index')
            ->has('users.data', 4) // 3 created + 1 authenticated user
        );
    }

    public function test_can_filter_users_by_search(): void
    {
        User::factory()->create([
            'name' => 'John',
            'last_name' => 'Doe',
            'email' => 'john.doe@example.com',
        ]);

        User::factory()->create([
            'name' => 'Jane',
            'last_name' => 'Smith',
            'email' => 'jane.smith@example.com',
        ]);

        $response = $this->actingAs($this->user)
            ->get(route('users.index', ['search' => 'John']));

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page
            ->component('Users/Index')
            ->has('users.data', 1)
        );
    }

    public function test_can_show_user(): void
    {
        $testUser = User::factory()->create();
        $testUser->workspaces()->attach($this->workspace);

        $response = $this->actingAs($this->user)->get(route('users.show', $testUser->id));

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page
            ->component('Users/Show')
            ->has('user')
            ->where('user.id', $testUser->id)
        );
    }

    public function test_can_show_invite_form(): void
    {
        $response = $this->actingAs($this->user)->get(route('users.invite'));

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page
            ->component('Users/Invite')
            ->has('stats')
            ->has('availableRoles')
            ->has('availablePositions')
            ->has('availableWorkspaces')
            ->has('availableDepartments')
            ->has('availableLocales')
        );
    }

    public function test_can_create_user(): void
    {
        $data = [
            'name' => 'New',
            'last_name' => 'User',
            'email' => 'newuser@example.com',
            'password' => 'Password123',
            'password_confirmation' => 'Password123',
            'roles' => ['user'],
            'workspace_ids' => [$this->workspace->id],
            'department_id' => null,
            'position' => 'Developer',
            'locale' => 'en',
        ];

        $response = $this->actingAs($this->user)->post(route('users.store'), $data);

        $response->assertStatus(302);
        $this->assertDatabaseHas('users', [
            'name' => 'New',
            'last_name' => 'User',
            'email' => 'newuser@example.com',
        ]);
    }

    public function test_can_update_user(): void
    {
        $testUser = User::factory()->create([
            'name' => 'Original',
            'last_name' => 'Name',
        ]);
        $testUser->workspaces()->attach($this->workspace);

        $data = [
            'name' => 'Updated',
            'last_name' => 'Name',
            'email' => $testUser->email,
            'roles' => ['user'],
            'workspace_ids' => [$this->workspace->id],
            'department_id' => null,
            'position' => 'Manager',
            'locale' => 'de',
        ];

        $response = $this->actingAs($this->user)
            ->put(route('users.update', $testUser->id), $data);

        $response->assertStatus(302);
        $this->assertDatabaseHas('users', [
            'id' => $testUser->id,
            'name' => 'Updated',
            'position' => 'Manager',
        ]);
    }

    public function test_can_deactivate_user(): void
    {
        $testUser = User::factory()->create(['status' => 'active']);
        $testUser->workspaces()->attach($this->workspace);

        $response = $this->actingAs($this->user)
            ->post(route('users.deactivate', $testUser->id));

        $response->assertStatus(302);
        $this->assertDatabaseHas('users', [
            'id' => $testUser->id,
            'status' => 'inactive',
        ]);
    }

    public function test_can_restore_user(): void
    {
        $testUser = User::factory()->create(['status' => 'inactive']);
        $testUser->workspaces()->attach($this->workspace);

        $response = $this->actingAs($this->user)
            ->post(route('users.restore', $testUser->id));

        $response->assertStatus(302);
        $this->assertDatabaseHas('users', [
            'id' => $testUser->id,
            'status' => 'active',
        ]);
    }

    public function test_can_delete_user(): void
    {
        $testUser = User::factory()->create();
        $testUser->workspaces()->attach($this->workspace);

        $response = $this->actingAs($this->user)
            ->delete(route('users.destroy', $testUser->id));

        $response->assertStatus(302);
        $this->assertDatabaseMissing('users', ['id' => $testUser->id]);
    }

    public function test_user_data_includes_required_fields(): void
    {
        $testUser = User::factory()->create([
            'name' => 'Test',
            'last_name' => 'User',
            'email' => 'test@example.com',
            'position' => 'Developer',
        ]);
        $testUser->workspaces()->attach($this->workspace);

        $response = $this->actingAs($this->user)->get(route('users.show', $testUser->id));

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page
            ->where('user.first_name', 'Test')
            ->where('user.last_name', 'User')
            ->where('user.email', 'test@example.com')
        );
    }
}
