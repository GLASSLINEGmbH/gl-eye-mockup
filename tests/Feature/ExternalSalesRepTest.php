<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Src\Domain\Customers\Entities\Customer;
use Src\Domain\Maps\Entities\MapVisit;
use Src\Domain\Users\Entities\User;
use Tests\TestCase;

class ExternalSalesRepTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Seed required roles for tests
        DB::table('roles')->insertOrIgnore([
            ['id' => 1, 'name' => 'Super Admin', 'description' => 'Full access', 'is_system' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 3, 'name' => 'Sales Representative', 'description' => 'Sales rep', 'is_system' => 0, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 5, 'name' => 'External Sales Representative', 'description' => 'External sales rep', 'is_system' => 0, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    /**
     * Test that External Sales Rep role exists.
     */
    public function test_external_sales_rep_role_exists(): void
    {
        $role = DB::table('roles')
            ->where('name', 'External Sales Representative')
            ->first();

        $this->assertNotNull($role, 'External Sales Representative role should exist');
        $this->assertEquals('External Sales Representative', $role->name);
    }

    /**
     * Test that map visits created by External Sales Rep have is_external = true.
     */
    public function test_map_visit_is_external_flag_for_external_sales_rep(): void
    {
        // Create an External Sales Rep user
        $externalSalesRep = User::factory()->create();
        $externalSalesRep->roles()->attach(5); // External Sales Rep role ID

        // Create a customer to visit
        $customer = Customer::factory()->create();

        // Create a map visit
        $visit = MapVisit::create([
            'user_id' => $externalSalesRep->id,
            'visitable_type' => Customer::class,
            'visitable_id' => $customer->id,
            'visited_at' => now(),
        ]);

        // Refresh to get observer changes
        $visit->refresh();

        $this->assertTrue($visit->is_external, 'Visit by External Sales Rep should have is_external = true');
    }

    /**
     * Test that map visits created by regular Sales Rep have is_external = false.
     */
    public function test_map_visit_is_external_flag_for_regular_sales_rep(): void
    {
        // Create a regular Sales Rep user
        $salesRep = User::factory()->create();
        $salesRep->roles()->attach(3); // Sales Rep role ID

        // Create a customer to visit
        $customer = Customer::factory()->create();

        // Create a map visit
        $visit = MapVisit::create([
            'user_id' => $salesRep->id,
            'visitable_type' => Customer::class,
            'visitable_id' => $customer->id,
            'visited_at' => now(),
        ]);

        // Refresh to get observer changes
        $visit->refresh();

        $this->assertFalse($visit->is_external, 'Visit by regular Sales Rep should have is_external = false');
    }
}
