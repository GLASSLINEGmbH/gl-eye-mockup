<?php

declare(strict_types=1);

namespace Tests\Feature\Offer;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Mockery;
use Mockery\MockInterface;
use Src\Domain\Authorization\Contracts\PermissionResolverInterface;
use Src\Domain\Catalog\Entities\Collection;
use Src\Domain\Catalog\Entities\ProductVariant;
use Src\Domain\Country\Entities\Country;
use Src\Domain\Customers\Entities\Customer;
use Src\Domain\Offer\Entities\Offer;
use Src\Domain\Offer\Enums\OfferSalesStage;
use Src\Domain\Offer\Enums\OfferStatus;
use Src\Domain\Users\Entities\User;
use Src\Domain\Workspace\Entities\Workspace;
use Tests\TestCase;

class OfferControllerTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    private User $user;

    private Workspace $workspace;

    private Country $country;

    private Customer $customer;

    protected function setUp(): void
    {
        parent::setUp();

        // Create country with currency
        $this->country = Country::factory()->create([
            'vat_rate' => 19.0,
        ]);

        // Create test workspace
        $this->workspace = Workspace::factory()->create([
            'country_id' => $this->country->id,
        ]);

        $this->user = User::factory()->create();

        // Link user to workspace
        $this->user->workspaces()->attach($this->workspace);
        $this->user->setActiveWorkspace($this->workspace->id);

        // Create test customer
        $this->customer = Customer::factory()->create([
            'workspace_id' => $this->workspace->id,
            'country_id' => $this->country->id,
        ]);

        // Create address for customer
        \Src\Domain\Customers\Entities\CustomerAddress::create([
            'customer_id' => $this->customer->id,
            'address_type' => 'both',
            'street' => 'Test St',
            'city' => 'Test City',
            'postal_code' => '12345',
            'country_id' => $this->country->id,
        ]);

        // Create term types
        \Src\Domain\Customers\Entities\PaymentTermType::firstOrCreate(
            ['code' => 'prepayment'],
            ['name' => 'Prepayment', 'workspace_id' => $this->workspace->id, 'is_active' => true]
        );
        \Src\Domain\Customers\Entities\DeliveryTermType::firstOrCreate(
            ['code' => 'dap'],
            ['name' => 'DAP', 'workspace_id' => $this->workspace->id, 'is_active' => true]
        );

        // Mock permission resolver to always return true
        $this->instance(
            PermissionResolverInterface::class,
            Mockery::mock(PermissionResolverInterface::class, function (MockInterface $mock) {
                $mock->shouldReceive('resolve')->andReturn(true);
                $mock->shouldReceive('getAllPermissionsForUser')->andReturn([]);
            })
        );
    }

    public function test_list_offers_is_scoped_to_user(): void
    {
        // Create 3 offers for this user
        Offer::factory()->count(3)->create([
            'workspace_id' => $this->workspace->id,
            'user_id' => $this->user->id,
            'country_id' => $this->country->id,
            'currency_id' => $this->country->currency_id,
        ]);

        // Create 1 offer for another user in the same workspace
        $otherUser = User::factory()->create();
        $otherUser->workspaces()->attach($this->workspace);

        Offer::factory()->create([
            'workspace_id' => $this->workspace->id,
            'user_id' => $otherUser->id,
            'country_id' => $this->country->id,
            'currency_id' => $this->country->currency_id,
        ]);

        $response = $this->actingAs($this->user)->get(route('offers.index'));

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page
            ->component('Offers/Index')
            ->where('offers.meta.total', 3)  // Only the 3 offers for $this->user
            ->has('summary.total')
            ->has('filters')
        );
    }

    public function test_can_filter_offers_by_number(): void
    {
        // Create offers
        $offer1 = Offer::factory()->create([
            'workspace_id' => $this->workspace->id,
            'user_id' => $this->user->id,
            'offer_no' => 'OFF-2024-00001',
            'country_id' => $this->country->id,
            'currency_id' => $this->country->currency_id,
        ]);

        Offer::factory()->create([
            'workspace_id' => $this->workspace->id,
            'user_id' => $this->user->id,
            'offer_no' => 'OFF-2024-00002',
            'country_id' => $this->country->id,
            'currency_id' => $this->country->currency_id,
        ]);

        // Filter by specific number
        $response = $this->actingAs($this->user)->get(route('offers.index', ['number' => '00001']));

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page
            ->component('Offers/Index')
            ->where('offers.meta.total', 1)
            ->where('offers.data.0.id', $offer1->id)
        );
    }

    public function test_can_show_create_form(): void
    {
        $response = $this->actingAs($this->user)->get(route('offers.create'));

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page
            ->component('Offers/Create')
            ->has('contactPartners')
            ->has('systems')
            ->has('generalCategories')
            ->has('defaultSettings')
            ->missing('shippingMethodDescriptions')
        );
    }

    public function test_can_show_edit_form(): void
    {
        $offer = Offer::factory()->create([
            'workspace_id' => $this->workspace->id,
            'user_id' => $this->user->id,
            'customer_id' => $this->customer->id,
            'country_id' => $this->country->id,
            'currency_id' => $this->country->currency_id,
        ]);

        $response = $this->actingAs($this->user)->get(route('offers.edit', $offer->id));

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page
            ->component('Offers/Create')
            ->has('existingOffer')
            ->where('existingOffer.id', $offer->id)
            ->missing('shippingMethodDescriptions')
        );
    }

    public function test_can_create_offer(): void
    {
        $data = [
            'customer_id' => $this->customer->id,
            'title' => 'Test Offer',
            'vat_rate' => 19.0,
            'country_id' => $this->country->id,
            'currency_id' => $this->country->currency_id,
            'sales_stage' => OfferSalesStage::BudgetPriceIndication->value,
        ];

        $response = $this->actingAs($this->user)->post(route('offers.store'), $data);

        $response->assertStatus(302);
        $this->assertDatabaseHas('offers', [
            'workspace_id' => $this->workspace->id,
            'user_id' => $this->user->id,
            'customer_id' => $this->customer->id,
            'title' => 'Test Offer',
            'status' => OfferStatus::Draft->value,
            'sales_stage' => OfferSalesStage::BudgetPriceIndication->value,
        ]);
    }

    public function test_can_update_offer(): void
    {
        $offer = Offer::factory()->create([
            'workspace_id' => $this->workspace->id,
            'user_id' => $this->user->id,
            'title' => 'Original Title',
            'country_id' => $this->country->id,
            'currency_id' => $this->country->currency_id,
        ]);

        $data = [
            'id' => $offer->id,
            'title' => 'Updated Title',
            'customerId' => $this->customer->id,
            'countryId' => $this->country->id,
            'currencyId' => $this->country->currency_id,
            'vatRate' => 19.0,
            'sales_stage' => OfferSalesStage::WrittenOrderReceived->value,
        ];

        $response = $this->actingAs($this->user)->post(route('offers.store'), $data);

        $response->assertStatus(302);
        $this->assertDatabaseHas('offers', [
            'id' => $offer->id,
            'title' => 'Updated Title',
            'customer_id' => $this->customer->id,
            'sales_stage' => OfferSalesStage::WrittenOrderReceived->value,
        ]);
    }

    public function test_can_add_items_to_offer(): void
    {
        $offer = Offer::factory()->create([
            'workspace_id' => $this->workspace->id,
            'user_id' => $this->user->id,
            'country_id' => $this->country->id,
            'currency_id' => $this->country->currency_id,
        ]);

        $variant = ProductVariant::factory()->create();

        $data = [
            'id' => $offer->id,
            'items' => [
                [
                    'product_variant_id' => $variant->id,
                    'quantity' => 10,
                    'name' => 'Test Product',
                    'uom' => 'pcs',
                ],
            ],
        ];

        $response = $this->actingAs($this->user)->post(route('offers.store'), $data);

        $response->assertStatus(302);
        $this->assertDatabaseHas('offer_items', [
            'offer_id' => $offer->id,
            'product_variant_id' => $variant->id,
            'quantity' => 10,
        ]);
    }

    public function test_can_show_offer(): void
    {
        $offer = Offer::factory()->create([
            'workspace_id' => $this->workspace->id,
            'user_id' => $this->user->id,
            'customer_id' => $this->customer->id,
            'country_id' => $this->country->id,
            'currency_id' => $this->country->currency_id,
        ]);

        $response = $this->actingAs($this->user)->get(route('offers.show', $offer->id));

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page
            ->component('Offers/Show')
            ->has('offer')
            ->where('offer.id', $offer->id)
        );
    }

    public function test_can_update_offer_step(): void
    {
        $offer = Offer::factory()->create([
            'workspace_id' => $this->workspace->id,
            'user_id' => $this->user->id,
            'current_step' => 1,
            'country_id' => $this->country->id,
            'currency_id' => $this->country->currency_id,
        ]);

        $response = $this->actingAs($this->user)
            ->post(route('offers.updateStep', $offer->id), ['step' => 2]);

        $response->assertStatus(302);
        $this->assertDatabaseHas('offers', [
            'id' => $offer->id,
            'current_step' => 2,
        ]);
    }

    public function test_can_confirm_offer(): void
    {
        $paymentTerm = \Src\Domain\Customers\Entities\PaymentTermType::first();
        $deliveryTerm = \Src\Domain\Customers\Entities\DeliveryTermType::first();

        $offer = Offer::factory()->create([
            'workspace_id' => $this->workspace->id,
            'user_id' => $this->user->id,
            'customer_id' => $this->customer->id,
            'title' => 'Test Offer',
            'country_id' => $this->country->id,
            'currency_id' => $this->country->currency_id,
            'contact_partner_ids' => [1],
            'payment_term_type_id' => $paymentTerm->id,
            'delivery_term_type_id' => $deliveryTerm->id,
        ]);

        // Add at least one item (required for confirmation)
        $variant = ProductVariant::factory()->create();
        $offer->items()->create([
            'product_variant_id' => $variant->id,
            'quantity' => 1,
            'unit_price' => 100,
            'name' => 'Test Product',
        ]);

        $response = $this->actingAs($this->user)
            ->post(route('offers.confirm', $offer->id));

        $response->assertStatus(200);
        $this->assertDatabaseHas('offers', [
            'id' => $offer->id,
        ]);

        $offer->refresh();
        $this->assertNotNull($offer->pdf_preview_confirmed_at);
        $this->assertEquals($this->user->id, $offer->confirmed_by);
    }

    public function test_can_unconfirm_offer(): void
    {
        $paymentTerm = \Src\Domain\Customers\Entities\PaymentTermType::first();
        $deliveryTerm = \Src\Domain\Customers\Entities\DeliveryTermType::first();

        $offer = Offer::factory()->create([
            'workspace_id' => $this->workspace->id,
            'user_id' => $this->user->id,
            'customer_id' => $this->customer->id,
            'pdf_preview_confirmed_at' => now(),
            'confirmed_by' => $this->user->id,
            'country_id' => $this->country->id,
            'currency_id' => $this->country->currency_id,
            'contact_partner_ids' => [1],
            'payment_term_type_id' => $paymentTerm->id,
            'delivery_term_type_id' => $deliveryTerm->id,
        ]);

        $response = $this->actingAs($this->user)
            ->post(route('offers.unconfirm', $offer->id));

        $response->assertStatus(200);
        $this->assertDatabaseHas('offers', [
            'id' => $offer->id,
            'pdf_preview_confirmed_at' => null,
            'confirmed_by' => null,
        ]);
    }

    public function test_offer_auto_generates_title(): void
    {
        $system = Collection::factory()->create([
            'name' => 'Test System',
            'translations' => ['en' => ['name' => 'Test System'], 'de' => ['name' => 'Test System']],
        ]);

        $data = [
            'customer_id' => $this->customer->id,
            'system_id' => $system->id,
            // No title provided
            'country_id' => $this->country->id,
            'currency_id' => $this->country->currency_id,
            'vat_rate' => 19.0,
        ];

        $response = $this->actingAs($this->user)->post(route('offers.store'), $data);

        $response->assertSessionHasNoErrors();
        $response->assertStatus(302);

        $offer = Offer::where('customer_id', $this->customer->id)->first();
        $this->assertNotNull($offer->title);
        $this->assertStringContainsString($this->customer->company_name ?? $this->customer->name, $offer->title);
    }

    public function test_cannot_access_offer_from_different_workspace(): void
    {
        // Override mock to return false for wildcard access
        $this->instance(
            PermissionResolverInterface::class,
            Mockery::mock(PermissionResolverInterface::class, function (MockInterface $mock) {
                $mock->shouldReceive('resolve')->andReturn(false);
                $mock->shouldReceive('getAllPermissionsForUser')->andReturn([]);
            })
        );

        $otherWorkspace = Workspace::factory()->create();
        $offer = Offer::factory()->create([
            'workspace_id' => $otherWorkspace->id,
        ]);

        $response = $this->actingAs($this->user)->get(route('offers.show', $offer->id));

        // Should be forbidden or not found
        $this->assertTrue(in_array($response->status(), [403, 404]));
    }

    public function test_wizard_loads_system_categories_when_system_selected(): void
    {
        $system = Collection::factory()->create();

        $response = $this->actingAs($this->user)
            ->get(route('offers.create', ['system_id' => $system->id]));

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page
            ->component('Offers/Create')
            ->has('systemCategories')
        );
    }
}
