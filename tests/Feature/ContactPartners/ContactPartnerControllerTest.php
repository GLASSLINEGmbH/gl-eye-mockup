<?php

declare(strict_types=1);

namespace Tests\Feature\ContactPartners;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Mockery;
use Mockery\MockInterface;
use Src\Domain\Authorization\Contracts\PermissionResolverInterface;
use Src\Domain\ContactPartners\Entities\ContactPartner;
use Src\Domain\Users\Entities\User;
use Src\Domain\Workspace\Entities\Workspace;
use Tests\TestCase;

class ContactPartnerControllerTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    private User $user;

    private $workspace;

    protected function setUp(): void
    {
        parent::setUp();

        // Create test user and workspace
        $this->workspace = Workspace::factory()->create();
        $this->user = User::factory()->create();

        // Link user to workspace
        $this->user->workspaces()->attach($this->workspace);

        // Set as active workspace in preferences
        $this->user->setActiveWorkspace($this->workspace->id);

        // Mock permission resolver to always return true (bypassing authorization for controller testing)
        $this->instance(
            PermissionResolverInterface::class,
            Mockery::mock(PermissionResolverInterface::class, function (MockInterface $mock) {
                $mock->shouldReceive('resolve')->andReturn(true);
                $mock->shouldReceive('getAllPermissionsForUser')->andReturn([]);
            })
        );
    }

    public function test_can_list_contact_partners(): void
    {
        ContactPartner::factory()->count(3)->create([
            'workspace_id' => $this->workspace->id,
        ]);

        $response = $this->actingAs($this->user)->get(route('contact-partners.index'));

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page
            ->component('ContactPartners/Index')
            ->has('contactPartners.data', 3)
        );
    }

    public function test_can_show_contact_partner(): void
    {
        $contactPartner = ContactPartner::factory()->create([
            'workspace_id' => $this->workspace->id,
        ]);

        $response = $this->actingAs($this->user)->get(route('contact-partners.show', $contactPartner));

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page
            ->component('ContactPartners/Show')
            ->has('contactPartner')
        );
    }

    public function test_can_create_contact_partner(): void
    {
        $data = [
            'name' => 'John Doe',
            'title' => 'Sales Manager',
            'email' => 'john@example.com',
            'phone' => '123456789',
        ];

        $response = $this->actingAs($this->user)->post(route('contact-partners.store'), $data);

        $response->assertStatus(302);
        $this->assertDatabaseHas('contact_partners', [
            'name' => 'John Doe',
            'workspace_id' => $this->workspace->id,
        ]);
    }

    public function test_can_update_contact_partner(): void
    {
        $contactPartner = ContactPartner::factory()->create([
            'workspace_id' => $this->workspace->id,
        ]);

        $data = [
            'name' => 'Jane Doe',
            'title' => 'Updated Title',
        ];

        $response = $this->actingAs($this->user)->put(route('contact-partners.update', $contactPartner), $data);

        $response->assertStatus(302);
        $this->assertDatabaseHas('contact_partners', [
            'id' => $contactPartner->id,
            'name' => 'Jane Doe',
            'title' => 'Updated Title',
        ]);
    }

    public function test_can_delete_contact_partner(): void
    {
        $contactPartner = ContactPartner::factory()->create([
            'workspace_id' => $this->workspace->id,
        ]);

        $response = $this->actingAs($this->user)->delete(route('contact-partners.destroy', $contactPartner));

        $response->assertStatus(302);
        $this->assertDatabaseMissing('contact_partners', ['id' => $contactPartner->id]);
    }

    public function test_cannot_see_contact_partners_from_other_workspace(): void
    {
        $otherWorkspace = Workspace::factory()->create();
        ContactPartner::factory()->create([
            'workspace_id' => $otherWorkspace->id,
        ]);

        $response = $this->actingAs($this->user)->get(route('contact-partners.index'));

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page
            ->component('ContactPartners/Index')
            ->has('contactPartners.data', 0)
        );
    }
}
