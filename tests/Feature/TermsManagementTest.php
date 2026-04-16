<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Src\Domain\Authorization\Entities\Permission;
use Src\Domain\Authorization\Entities\PermissionAssignment;
use Src\Domain\Authorization\Entities\Role;
use Src\Domain\Country\Entities\Country;
use Src\Domain\Customers\Entities\DeliveryTermType;
use Src\Domain\Customers\Entities\PaymentTermType;
use Src\Domain\Customers\Entities\ShippingMethodType;
use Src\Domain\TermsPackages\Entities\TermsPackage;
use Src\Domain\Users\Entities\User;
use Src\Domain\Workspace\Entities\Workspace;
use Tests\TestCase;

class TermsManagementTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected Workspace $workspace1;

    protected Workspace $workspace2;

    protected TermsPackage $package1;

    protected TermsPackage $package2;

    protected Country $country;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();

        // Create Super Admin role with full access
        $permission = Permission::create([
            'resource' => '*',
            'action' => '*',
            'description' => 'Super Admin Access',
        ]);

        $role = Role::create([
            'name' => 'Super Admin',
            'is_system' => true,
        ]);

        PermissionAssignment::create([
            'permission_id' => $permission->id,
            'assignable_type' => 'role',
            'assignable_id' => $role->id,
            'granted' => true,
        ]);

        $this->user->roles()->attach($role->id);

        $this->country = Country::factory()->create(['code' => 'DE', 'name' => 'Germany']);
        $country2 = Country::factory()->create(['code' => 'FR', 'name' => 'France']);

        $this->workspace1 = Workspace::factory()->create(['name' => 'Workspace One', 'slug' => 'ws1', 'country_id' => $this->country->id]);
        $this->workspace2 = Workspace::factory()->create(['name' => 'Workspace Two', 'slug' => 'ws2', 'country_id' => $country2->id]);

        // Ensure user has access to workspaces (though Super Admin overrides this check)
        $this->user->workspaces()->attach([$this->workspace1->id, $this->workspace2->id]);
        $this->user->setActiveWorkspaceId($this->workspace1->id);

        $this->package1 = TermsPackage::factory()->create([
            'workspace_id' => $this->workspace1->id,
            'name' => 'WS1 Package',
            'is_default' => true,
        ]);

        $this->package2 = TermsPackage::factory()->create([
            'workspace_id' => $this->workspace2->id,
            'name' => 'WS2 Package',
            'is_default' => true,
        ]);

        // Manually set active workspace preference
        $this->user->setActiveWorkspaceId($this->workspace1->id);
    }

    /**
     * Test that terms can have the same code in different workspaces (isolation).
     */
    public function test_can_have_duplicate_codes_in_different_workspaces(): void
    {
        // Add "NET30" to Workspace 1
        $term1 = PaymentTermType::factory()->create(['code' => 'NET30', 'name' => 'WS1 Net 30']);
        $this->package1->paymentOptions()->attach($term1->id, ['is_default' => true]);

        // Add "NET30" to Workspace 2
        $term2 = PaymentTermType::factory()->create(['code' => 'NET30', 'name' => 'WS2 Net 30']);
        $this->package2->paymentOptions()->attach($term2->id, ['is_default' => true]);

        $this->assertEquals(2, PaymentTermType::where('code', 'NET30')->count());
    }

    /**
     * Test that fetching terms for a workspace only returns its associated terms.
     */
    public function test_workspace_only_sees_its_own_terms(): void
    {
        // WS1 terms
        $term1 = PaymentTermType::factory()->create(['name' => 'WS1 Term']);
        $this->package1->paymentOptions()->attach($term1->id, ['is_default' => true]);

        // WS2 terms
        $term2 = PaymentTermType::factory()->create(['name' => 'WS2 Term']);
        $this->package2->paymentOptions()->attach($term2->id, ['is_default' => true]);

        // Act as WS1
        $this->user->refresh();
        $this->actingAs($this->user);
        $this->assertTrue(Gate::allows('terms-packages.view-any'), 'Gate check failed in test prior to request');
        $this->user->setActiveWorkspaceId($this->workspace1->id);

        $response = $this->get('/terms-packages');
        $response->assertStatus(200);

        $data = $response->original->getData();
        // Inertia response wraps props in 'page' => 'props' when rendered as view
        $props = $data['page']['props'];
        $paymentTerms = collect($props['paymentTerms']);

        $this->assertTrue($paymentTerms->contains('name', 'WS1 Term'));
        $this->assertFalse($paymentTerms->contains('name', 'WS2 Term'));
    }

    /**
     * Test that creating a new term automatically links it to the active workspace's package.
     */
    public function test_creating_term_associates_it_with_active_workspace_package(): void
    {
        $this->user->refresh();
        $this->actingAs($this->user);
        $this->user->setActiveWorkspaceId($this->workspace1->id);

        $response = $this->postJson('/api/reference-data/payment-terms', [
            'code' => 'NEW_TERM',
            'name' => 'Newly Created Term',
            'days' => 30,
            'active' => true,
        ]);

        $response->assertStatus(200);
        $termId = $response->json('item.id');

        // Verify it exists in database
        $this->assertDatabaseHas('payment_term_types', ['id' => $termId, 'name' => 'Newly Created Term']);

        // Verify it is associated with WS1 Package
        $this->assertTrue($this->package1->paymentOptions()->where('payment_term_type_id', $termId)->exists());

        // Verify it is NOT associated with WS2 Package
        $this->assertFalse($this->package2->paymentOptions()->where('payment_term_type_id', $termId)->exists());
    }

    public function test_reference_data_seeder_loads_offer_terms_from_spreadsheet(): void
    {
        $this->seed(\Database\Seeders\ReferenceDataSeeder::class);

        $this->assertDatabaseHas('payment_term_types', [
            'code' => '07-3-30',
            'name' => '7 Tage mt 3% Skonto, 30 Tage rein netto (ohne Abzug)',
        ]);
        $this->assertDatabaseHas('payment_term_types', [
            'code' => 'SOFORT',
            'name' => 'Zahlung bei Lieferung sofort rein netto ohne Abzug.',
        ]);
        $this->assertDatabaseHas('delivery_term_types', [
            'code' => 'inkl. Verp',
            'name' => 'Inklusive Verpackung',
        ]);
        $this->assertDatabaseHas('delivery_term_types', [
            'code' => 'WERK o. VE',
            'name' => 'Ab Werk/ ausschlieBlich Verpackung',
        ]);
        $this->assertDatabaseHas('shipping_method_types', [
            'code' => 'AB WERK',
            'name' => 'Ab Werk zzgl. Transportkosten',
        ]);
        $this->assertDatabaseHas('shipping_method_types', [
            'code' => 'Stand DAP',
            'name' => 'Lieferung / Incoterm DAP "Delivered at Place" (= geliefert benannter Ort entladen',
        ]);
    }

    public function test_terms_page_no_longer_exposes_shipping_descriptions(): void
    {
        PaymentTermType::factory()->create(['name' => 'WS1 Term']);
        DeliveryTermType::factory()->create(['name' => 'WS1 Delivery']);
        ShippingMethodType::factory()->create(['name' => 'WS1 Shipping']);

        $this->user->refresh();
        $this->actingAs($this->user);
        $this->user->setActiveWorkspaceId($this->workspace1->id);

        $response = $this->get('/terms-packages');
        $response->assertStatus(200);

        $data = $response->original->getData();
        $props = $data['page']['props'];

        $this->assertArrayNotHasKey('shippingDescriptions', $props);
    }
}
