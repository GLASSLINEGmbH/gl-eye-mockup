<?php

declare(strict_types=1);

namespace Tests\Feature\TermsPackages;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Src\Domain\Customers\Entities\DeliveryTermType;
use Src\Domain\Customers\Entities\PaymentTermType;
use Src\Domain\TermsPackages\Entities\TermsPackage;
use Src\Domain\Users\Entities\User;
use Src\Domain\Workspace\Entities\Workspace;
use Tests\TestCase;

class TermsPackageControllerTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private Workspace $workspace;

    protected function setUp(): void
    {
        parent::setUp();

        // Create workspace
        $this->workspace = Workspace::factory()->create(['id' => 1]);

        // Create user and attach to workspace
        $this->user = User::factory()->create();
        $this->user->workspaces()->attach($this->workspace);
        $this->user->setActiveWorkspace($this->workspace->id);

        // Mock permission resolver
        $mockResolver = \Mockery::mock(\Src\Domain\Authorization\Contracts\PermissionResolverInterface::class);
        $mockResolver->shouldReceive('resolve')->andReturn(true);
        $mockResolver->shouldReceive('getAllPermissionsForUser')->andReturn([]);
        $this->app->instance(\Src\Domain\Authorization\Contracts\PermissionResolverInterface::class, $mockResolver);
    }

    public function test_can_list_packages(): void
    {
        TermsPackage::factory()->count(3)->create([
            'workspace_id' => $this->workspace->id,
        ]);

        $response = $this->actingAs($this->user)
            ->get(route('terms-packages.index'));

        $response->assertOk()
            ->assertInertia(fn ($page) => $page
                ->component('TermsPackages/Index')
                ->has('packages', 3)
            );
    }

    public function test_can_create_package(): void
    {
        $paymentTerm = PaymentTermType::factory()->create();
        $deliveryTerm = DeliveryTermType::factory()->create();

        $data = [
            'name' => 'Standard Package',
            'description' => 'Standard payment and delivery terms',
            'payment_term_type_id' => $paymentTerm->id,
            'delivery_term_type_id' => $deliveryTerm->id,
            'is_default' => false,
        ];

        $response = $this->actingAs($this->user)
            ->post(route('terms-packages.store'), $data);

        $response->assertRedirect();

        $this->assertDatabaseHas('terms_packages', [
            'name' => 'Standard Package',
            'workspace_id' => $this->workspace->id,
            'payment_term_type_id' => $paymentTerm->id,
        ]);
    }

    public function test_can_update_package(): void
    {
        $package = TermsPackage::factory()->create([
            'workspace_id' => $this->workspace->id,
            'name' => 'Old Name',
        ]);

        $newPaymentTerm = PaymentTermType::factory()->create();

        $data = [
            'name' => 'Updated Name',
            'payment_term_type_id' => $newPaymentTerm->id,
        ];

        $response = $this->actingAs($this->user)
            ->put(route('terms-packages.update', $package->id), $data);

        $response->assertRedirect();

        $this->assertDatabaseHas('terms_packages', [
            'id' => $package->id,
            'name' => 'Updated Name',
            'payment_term_type_id' => $newPaymentTerm->id,
        ]);
    }

    public function test_can_delete_package(): void
    {
        $package = TermsPackage::factory()->create([
            'workspace_id' => $this->workspace->id,
        ]);

        $response = $this->actingAs($this->user)
            ->delete(route('terms-packages.destroy', $package->id));

        $response->assertRedirect();
        $this->assertDatabaseMissing('terms_packages', ['id' => $package->id]);
    }

    public function test_only_shows_packages_from_current_workspace(): void
    {
        // Create another workspace
        $otherWorkspace = Workspace::factory()->create(['id' => 2]);

        // Create packages in both workspaces
        TermsPackage::factory()->count(2)->create([
            'workspace_id' => $this->workspace->id,
        ]);
        TermsPackage::factory()->count(3)->create([
            'workspace_id' => $otherWorkspace->id,
        ]);

        $response = $this->actingAs($this->user)
            ->get(route('terms-packages.index'));

        $response->assertOk()
            ->assertInertia(fn ($page) => $page
                ->component('TermsPackages/Index')
                ->has('packages', 2) // Only shows packages from current workspace
            );
    }

    public function test_cannot_edit_package_from_different_workspace(): void
    {
        $otherWorkspace = Workspace::factory()->create(['id' => 2]);
        $package = TermsPackage::factory()->create([
            'workspace_id' => $otherWorkspace->id,
        ]);

        // Create a valid payment term in the OTHER workspace (where the package belongs)
        $paymentTerm = PaymentTermType::factory()->create(); // Factory creates detached, or we can attach to WS?
        // Actually validation just checks exists:payment_term_types,id.
        // As long as ID exists it passes validation rules.

        $response = $this->actingAs($this->user)
            ->put(route('terms-packages.update', $package->id), [
                'name' => 'Updated Name',
                'payment_term_type_id' => $paymentTerm->id,
            ]);

        if ($response->status() === 302) {
            dump(session('errors') ? session('errors')->all() : 'No errors');
        }

        $response->assertNotFound();
    }

    public function test_setting_as_default_unsets_other_defaults(): void
    {
        $existingDefault = TermsPackage::factory()->create([
            'workspace_id' => $this->workspace->id,
            'is_default' => true,
        ]);

        $newPackage = TermsPackage::factory()->create([
            'workspace_id' => $this->workspace->id,
            'is_default' => false,
        ]);

        $newPackage->setAsDefault();

        $this->assertDatabaseHas('terms_packages', [
            'id' => $existingDefault->id,
            'is_default' => false,
        ]);

        $this->assertDatabaseHas('terms_packages', [
            'id' => $newPackage->id,
            'is_default' => true,
        ]);
    }

    public function test_validation_fails_without_required_fields(): void
    {
        $response = $this->actingAs($this->user)
            ->post(route('terms-packages.store'), [
                'description' => 'Missing name and payment term',
            ]);

        $response->assertSessionHasErrors(['name', 'payment_term_type_id']);
    }
}
