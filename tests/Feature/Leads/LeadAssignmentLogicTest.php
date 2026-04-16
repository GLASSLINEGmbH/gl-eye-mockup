<?php

namespace Tests\Feature\Leads;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Src\Domain\Authorization\Entities\Role;
use Src\Domain\Currency\Entities\Currency;
use Src\Domain\Geo\Entities\Land;
use Src\Domain\Geo\Entities\Region;
use Src\Domain\Leads\Entities\Lead;
use Src\Domain\Leads\Entities\LeadCompany;
use Src\Domain\Users\Entities\User;
use Src\Domain\Workspace\Entities\Workspace;
use Tests\TestCase; // Add import

class LeadAssignmentLogicTest extends TestCase
{
    use RefreshDatabase;

    private Workspace $workspace;

    private Role $roleSalesRep;

    private Role $roleAdmin;

    private Region $regionSouth;

    private Region $regionNorth;

    protected function setUp(): void
    {
        parent::setUp();

        $this->workspace = Workspace::factory()->create();

        // Setup Roles
        $this->roleSalesRep = Role::firstOrCreate(['name' => 'Sales Representative']);
        $this->roleAdmin = Role::firstOrCreate(['name' => 'Admin']);

        // Setup Currency
        $currency = Currency::factory()->create(['code' => 'EUR', 'is_active' => true]);

        // Setup Regions
        $country = Land::create(['code' => 'DE', 'name' => 'Germany', 'is_active' => true, 'currency_id' => $currency->id]);
        $this->regionSouth = Region::create(['name' => 'South', 'country_id' => $country->id]);
        $this->regionNorth = Region::create(['name' => 'North', 'country_id' => $country->id]);
    }

    public function test_territory_and_role_match_happy_path()
    {
        // Setup Users
        $salesRep1 = User::factory()->create();
        $salesRep1->roles()->attach($this->roleSalesRep);
        // Assign to Region South via 'user_territories'
        DB::table('user_territories')->insert([
            'user_id' => $salesRep1->id,
            'region_id' => $this->regionSouth->id,
        ]);

        $admin1 = User::factory()->create();
        $admin1->roles()->attach($this->roleAdmin); // NOT Sales Rep
        DB::table('user_territories')->insert([
            'user_id' => $admin1->id,
            'region_id' => $this->regionSouth->id,
        ]);

        // Setup Lead in Region South
        $company = LeadCompany::factory()->create(['region_id' => $this->regionSouth->id]);
        $lead = Lead::factory()->create(['workspace_id' => $this->workspace->id, 'company_id' => $company->id]);

        // Action: Run Assignment Logic
        // We'll invoke the Command logic programmatically or emulate it since it's a Command
        // For testing, calling the logic inside AssignLeadsCommand is best done via Artisan if convenient, or checking the logic logic.
        // Given we modified AssignLeadsCommand logic directly, let's run the command.

        $this->artisan('leads:assign')
            ->expectsOutput('Lead assignment completed.')
            ->assertExitCode(0);

        // Expectation
        $lead->refresh();

        // Pivot check: SalesRep1 should be in assignedUsers
        $this->assertTrue($lead->assignedUsers->contains($salesRep1->id), 'SalesRep1 should be in assignedUsers pivot');

        // Should NOT be assigned to Admin1 (Primary or Pivot)
        $this->assertNotEquals($admin1->id, $lead->assigned_to_user_id);
        $this->assertFalse($lead->assignedUsers->contains($admin1->id), 'Admin1 should NOT be in assignedUsers pivot');
    }

    public function test_territory_mismatch()
    {
        // User in North
        $salesRep2 = User::factory()->create();
        $salesRep2->roles()->attach($this->roleSalesRep);
        DB::table('user_territories')->insert([
            'user_id' => $salesRep2->id,
            'region_id' => $this->regionNorth->id,
        ]);

        // Lead in South
        $company = LeadCompany::factory()->create(['region_id' => $this->regionSouth->id]);
        $lead = Lead::factory()->create(['workspace_id' => $this->workspace->id, 'company_id' => $company->id]);

        $this->artisan('leads:assign');

        $lead->refresh();

        // Should NOT be assigned to SalesRep2
        $this->assertNotEquals($salesRep2->id, $lead->assigned_to_user_id);
        $this->assertFalse($lead->assignedUsers->contains($salesRep2->id));
        $this->assertNull($lead->assigned_to_user_id);
    }

    public function test_all_eligible_sales_reps_get_assigned_via_pivot()
    {
        // SalesRep A in South
        $salesRepA = User::factory()->create();
        $salesRepA->roles()->attach($this->roleSalesRep);
        DB::table('user_territories')->insert([
            'user_id' => $salesRepA->id,
            'region_id' => $this->regionSouth->id,
        ]);

        // SalesRep B in South
        $salesRepB = User::factory()->create();
        $salesRepB->roles()->attach($this->roleSalesRep);
        DB::table('user_territories')->insert([
            'user_id' => $salesRepB->id,
            'region_id' => $this->regionSouth->id,
        ]);

        // New Lead in South
        $company = LeadCompany::factory()->create(['region_id' => $this->regionSouth->id]);
        $leadB = Lead::factory()->create(['workspace_id' => $this->workspace->id, 'company_id' => $company->id]);

        // Action
        $this->artisan('leads:assign');

        $leadB->refresh();

        // Expectation: BOTH Rep A and Rep B should be in Pivot (Multi-Assignment)
        $this->assertTrue($leadB->assignedUsers->contains($salesRepA->id), 'Rep A should be in assignedUsers pivot');
        $this->assertTrue($leadB->assignedUsers->contains($salesRepB->id), 'Rep B should be in assignedUsers pivot');
    }

    public function test_no_eligible_user()
    {
        // Region East (No users setup)
        $country = Land::first();
        $regionEast = Region::create(['name' => 'East', 'country_id' => $country->id]);

        // Lead in East
        $company = LeadCompany::factory()->create(['region_id' => $regionEast->id]);
        $leadC = Lead::factory()->create(['workspace_id' => $this->workspace->id, 'company_id' => $company->id]);

        $this->artisan('leads:assign');

        $leadC->refresh();

        $this->assertNull($leadC->assigned_to_user_id, 'Lead should remain unassigned');
    }
}
