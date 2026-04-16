<?php

namespace Tests\Feature\ContactPartners;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Src\Domain\Authorization\Entities\Permission;
use Src\Domain\Authorization\Entities\Role;
use Src\Domain\ContactPartners\Entities\ContactPartner;
use Src\Domain\Users\Entities\User;
use Src\Domain\Workspace\Entities\Workspace;
use Tests\TestCase;

class ContactPartnerImageUploadTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    public function test_can_upload_image_during_creation()
    {
        $workspace = Workspace::factory()->create();
        $user = User::factory()->create();
        $user->workspaces()->attach($workspace);
        $user->setActiveWorkspaceId($workspace->id);
        $user->refresh();

        // Grant permissions via role (Admin role with wildcard permission)
        $permission = Permission::firstOrCreate(['resource' => '*', 'action' => '*']);
        $role = Role::firstOrCreate(['name' => 'Admin']);

        // Assign permission to role using permission_assignments table
        DB::table('permission_assignments')->insert([
            'permission_id' => $permission->id,
            'assignable_type' => 'role',
            'assignable_id' => $role->id,
            'granted' => true,
        ]);

        $user->roles()->attach($role);

        $file = UploadedFile::fake()->image('avatar.jpg');

        $response = $this->actingAs($user)
            ->post(route('contact-partners.store'), [
                'name' => 'John Doe',
                'title' => 'Mr.',
                'email' => 'john@example.com',
                'image' => $file,
            ]);

        $response->assertSessionHasNoErrors();

        $contactPartner = ContactPartner::first();
        $this->assertNotNull($contactPartner->image_path);
        Storage::disk('public')->assertExists($contactPartner->image_path);
    }
}
