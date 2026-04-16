<?php

declare(strict_types=1);

namespace Tests\Feature\Customers;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Src\Domain\Customers\Entities\Customer;
use Src\Domain\Customers\Entities\CustomerAddress;
use Src\Domain\Customers\Entities\CustomerType;
use Src\Domain\Customers\Entities\Industry;
use Src\Domain\Users\Entities\User;
use Tests\TestCase;

class CustomerControllerTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private $workspace;

    private $country;

    private $region;

    protected function setUp(): void
    {
        parent::setUp();

        // Create country
        $this->country = \Src\Domain\Country\Entities\Country::factory()->create([
            'id' => 1,
            'code' => 'DE',
            'name' => 'Germany',
        ]);

        // Create workspace
        $this->workspace = \Src\Domain\Workspace\Entities\Workspace::factory()->create([
            'id' => 1,
            'name' => 'Test Workspace',
            'country_id' => $this->country->id,
        ]);

        // Create region for Germany
        $this->region = \Illuminate\Support\Facades\DB::table('regions')->insertGetId([
            'name' => 'Test Region',
            'country_id' => $this->country->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Create user and assign to workspace
        $this->user = User::factory()->create();
        $this->user->workspaces()->attach($this->workspace);
        $this->user->setActiveWorkspace($this->workspace->id);

        // Assign user to the region as their territory
        $this->user->territories()->attach($this->region);

        $mockResolver = \Mockery::mock(\Src\Domain\Authorization\Contracts\PermissionResolverInterface::class);
        $mockResolver->shouldReceive('resolve')->andReturn(true);
        $mockResolver->shouldReceive('getAllPermissionsForUser')->andReturn([]);
        $this->app->instance(\Src\Domain\Authorization\Contracts\PermissionResolverInterface::class, $mockResolver);
    }

    /**
     * Helper to create a customer with an address in the test region.
     */
    private function createCustomerInRegion(array $customerData = []): Customer
    {
        $customer = Customer::factory()->create(array_merge([
            'workspace_id' => $this->workspace->id,
            'country_id' => $this->country->id,
        ], $customerData));

        // Create address with region
        CustomerAddress::create([
            'customer_id' => $customer->id,
            'street' => 'Test Street 1',
            'city' => 'Test City',
            'postal_code' => '12345',
            'country_id' => $this->country->id,
            'region_id' => $this->region,
            'is_default' => true,
            'address_type' => 'both',
        ]);

        // Attach customer to region via pivot table (this is what the query uses)
        $customer->regions()->attach($this->region);

        return $customer;
    }

    public function test_can_list_customers(): void
    {
        // Create 3 customers in the user's region
        $this->createCustomerInRegion();
        $this->createCustomerInRegion();
        $this->createCustomerInRegion();

        $response = $this->actingAs($this->user)
            ->get(route('customers.index'));

        $response->assertOk()
            ->assertInertia(fn ($page) => $page
                ->component('Customers/Index')
                ->has('customers.data', 3)
            );
    }

    public function test_can_filter_customers_by_search(): void
    {
        $this->createCustomerInRegion(['name' => 'Specific Customer Name']);
        $this->createCustomerInRegion(['name' => 'Other Guy']);

        $response = $this->actingAs($this->user)
            ->get(route('customers.index', ['search' => 'Specific']));

        $response->assertOk()
            ->assertInertia(fn ($page) => $page
                ->component('Customers/Index')
                ->has('customers.data', 1)
                ->where('customers.data.0.name', 'Specific Customer Name')
            );
    }

    public function test_can_show_customer_details(): void
    {
        $customer = Customer::factory()->create([
            'workspace_id' => $this->workspace->id,
            'country_id' => $this->country->id,
        ]);

        $response = $this->actingAs($this->user)
            ->get(route('customers.show', $customer->id));

        $response->assertOk()
            ->assertInertia(fn ($page) => $page
                ->component('Customers/Show')
                ->has('customer')
                ->where('customer.id', $customer->id)
            );
    }

    public function test_can_store_customer(): void
    {
        $customerType = CustomerType::factory()->create();
        $industry = Industry::factory()->create();

        $data = [
            'name' => 'New Test Customer',
            'email' => 'new@example.com',
            'company' => 'Test Corp',
            'salutation' => 'mr',
            'customer_type_id' => (string) $customerType->id,
            'industry_id' => (string) $industry->id,
            'country_id' => (string) $this->country->id,
            'phone' => '123456789',
            'street' => 'Test Street 1',
            'city' => 'Test City',
            'postal_code' => '12345',
            'state' => 'Test State',
            'address_country_id' => (string) $this->country->id,
        ];

        $response = $this->actingAs($this->user)
            ->post(route('customers.store'), $data);

        $response->assertRedirect();
        $this->assertDatabaseHas('customers', [
            'name' => 'New Test Customer',
            'email' => 'new@example.com',
            'workspace_id' => $this->workspace->id,
        ]);
    }

    public function test_can_update_customer(): void
    {
        $customer = Customer::factory()->create([
            'workspace_id' => $this->workspace->id,
            'country_id' => $this->country->id,
        ]);

        $data = [
            'name' => 'Updated Name',
            'email' => $customer->email,
            'company' => 'Updated Corp',
            'customer_type_id' => (string) $customer->customer_type_id,
            'industry_id' => (string) $customer->industry_id,
            'country_id' => (string) $this->country->id,
            'street' => 'Updated Street',
            'city' => 'Updated City',
            'postal_code' => '54321',
            'state' => 'Updated State',
            'address_country_id' => (string) $this->country->id,
        ];

        $response = $this->actingAs($this->user)
            ->put(route('customers.update', $customer->id), $data);

        $response->assertRedirect(route('customers.show', $customer->id));
        $this->assertDatabaseHas('customers', [
            'id' => $customer->id,
            'name' => 'Updated Name',
        ]);
    }

    public function test_can_soft_delete_customer(): void
    {
        $customer = Customer::factory()->create([
            'workspace_id' => $this->workspace->id,
            'country_id' => $this->country->id,
        ]);

        $response = $this->actingAs($this->user)
            ->delete(route('customers.destroy', $customer->id));

        $response->assertRedirect();
        $this->assertSoftDeleted('customers', ['id' => $customer->id]);
    }

    public function test_can_restore_customer(): void
    {
        $customer = Customer::factory()->create([
            'workspace_id' => $this->workspace->id,
            'country_id' => $this->country->id,
            'deleted_at' => now(),
        ]);

        $this->assertSoftDeleted('customers', ['id' => $customer->id]);

        $response = $this->actingAs($this->user)
            ->post(route('customers.restore', $customer->id));

        $response->assertRedirect();
        $this->assertDatabaseHas('customers', [
            'id' => $customer->id,
            'deleted_at' => null,
        ]);
    }
}
