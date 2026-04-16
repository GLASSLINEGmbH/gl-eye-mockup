<?php

declare(strict_types=1);

namespace Tests\Feature\Maps;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\Test;
use Src\Application\Maps\Services\WorkspaceReassignmentService;
use Src\Domain\Country\Entities\Country;
use Src\Domain\Customers\Entities\Customer;
use Src\Domain\Customers\Entities\CustomerAddress;
use Src\Domain\Leads\Entities\Lead;
use Src\Domain\Leads\Entities\LeadCompany;
use Src\Domain\Users\Entities\User;
use Src\Domain\Workspace\Entities\Workspace;
use Tests\TestCase;

class WorkspaceReassignmentServiceTest extends TestCase
{
    use RefreshDatabase;

    private WorkspaceReassignmentService $service;

    private Country $germany;

    private Country $austria;

    private Country $switzerland;

    private Workspace $workspaceDe;

    private Workspace $workspaceAt;

    private Workspace $workspaceCh;

    protected function setUp(): void
    {
        parent::setUp();

        $this->service = new WorkspaceReassignmentService;

        // Create countries
        $this->germany = Country::factory()->create(['id' => 1, 'code' => 'DE', 'name' => 'Deutschland']);
        $this->austria = Country::factory()->create(['id' => 2, 'code' => 'AT', 'name' => 'Österreich']);
        $this->switzerland = Country::factory()->create(['id' => 15, 'code' => 'CH', 'name' => 'Switzerland']);

        // Create workspaces
        $this->workspaceDe = Workspace::factory()->create(['id' => 1, 'name' => 'Deutschland', 'country_id' => $this->germany->id]);
        $this->workspaceAt = Workspace::factory()->create(['id' => 2, 'name' => 'Österreich', 'country_id' => $this->austria->id]);
        $this->workspaceCh = Workspace::factory()->create(['id' => 15, 'name' => 'Switzerland', 'country_id' => $this->switzerland->id]);
    }

    // ───────────────────────────────────────
    // Customer Reassignment
    // ───────────────────────────────────────

    #[Test]
    public function it_reassigns_customer_from_germany_to_austria(): void
    {
        $customer = Customer::factory()->create([
            'workspace_id' => $this->workspaceDe->id,
            'country_id' => $this->germany->id,
            'company' => 'Tischlerei Test',
        ]);

        CustomerAddress::factory()->create([
            'customer_id' => $customer->id,
            'country_id' => $this->germany->id,
            'is_default' => true,
        ]);

        $this->service->reassignCustomer($customer, 'AT');

        $customer->refresh();
        $this->assertEquals($this->workspaceAt->id, $customer->workspace_id);
        $this->assertEquals($this->austria->id, $customer->country_id);

        // Address should also be updated
        $this->assertDatabaseHas('customer_addresses', [
            'customer_id' => $customer->id,
            'country_id' => $this->austria->id,
        ]);
    }

    #[Test]
    public function it_does_not_reassign_customer_already_in_correct_workspace(): void
    {
        $customer = Customer::factory()->create([
            'workspace_id' => $this->workspaceAt->id,
            'country_id' => $this->austria->id,
        ]);

        $this->service->reassignCustomer($customer, 'AT');

        $customer->refresh();
        $this->assertEquals($this->workspaceAt->id, $customer->workspace_id);
    }

    #[Test]
    public function it_skips_customer_if_duplicate_exists_in_target_workspace(): void
    {
        // Existing customer in Austria workspace
        Customer::factory()->create([
            'workspace_id' => $this->workspaceAt->id,
            'country_id' => $this->austria->id,
            'company' => 'Duplicate Corp',
        ]);

        // Customer incorrectly in Germany workspace
        $wrongCustomer = Customer::factory()->create([
            'workspace_id' => $this->workspaceDe->id,
            'country_id' => $this->germany->id,
            'company' => 'Duplicate Corp',
        ]);

        $this->service->reassignCustomer($wrongCustomer, 'AT');

        $wrongCustomer->refresh();
        // Should remain in Germany because duplicate exists
        $this->assertEquals($this->workspaceDe->id, $wrongCustomer->workspace_id);
    }

    #[Test]
    public function it_does_nothing_for_unknown_country_code(): void
    {
        $customer = Customer::factory()->create([
            'workspace_id' => $this->workspaceDe->id,
            'country_id' => $this->germany->id,
        ]);

        $this->service->reassignCustomer($customer, 'XX');

        $customer->refresh();
        $this->assertEquals($this->workspaceDe->id, $customer->workspace_id);
    }

    // ───────────────────────────────────────
    // Lead Reassignment
    // ───────────────────────────────────────

    #[Test]
    public function it_reassigns_lead_from_germany_to_austria(): void
    {
        $lead = Lead::factory()->create([
            'workspace_id' => $this->workspaceDe->id,
        ]);

        $this->service->reassignLead($lead, 'AT');

        $lead->refresh();
        $this->assertEquals($this->workspaceAt->id, $lead->workspace_id);
    }

    #[Test]
    public function it_does_not_reassign_lead_already_in_correct_workspace(): void
    {
        $lead = Lead::factory()->create([
            'workspace_id' => $this->workspaceAt->id,
        ]);

        $this->service->reassignLead($lead, 'AT');

        $lead->refresh();
        $this->assertEquals($this->workspaceAt->id, $lead->workspace_id);
    }

    #[Test]
    public function it_clears_seller_when_reassigning_lead_if_seller_not_in_new_workspace(): void
    {
        // Create a seller attached to Germany workspace only
        $seller = User::factory()->create();
        DB::table('user_workspace')->insert([
            'user_id' => $seller->id,
            'workspace_id' => $this->workspaceDe->id,
        ]);

        $lead = Lead::factory()->create([
            'workspace_id' => $this->workspaceDe->id,
            'assigned_to_user_id' => $seller->id,
        ]);

        $this->service->reassignLead($lead, 'AT');

        $lead->refresh();
        $this->assertEquals($this->workspaceAt->id, $lead->workspace_id);
        // Seller should be cleared (or reassigned) since they're not in AT workspace
        $this->assertNotEquals($seller->id, $lead->assigned_to_user_id);
    }

    #[Test]
    public function it_keeps_seller_when_reassigning_lead_if_seller_belongs_to_new_workspace(): void
    {
        // Create a seller attached to BOTH workspaces
        $seller = User::factory()->create();
        DB::table('user_workspace')->insert([
            ['user_id' => $seller->id, 'workspace_id' => $this->workspaceDe->id],
            ['user_id' => $seller->id, 'workspace_id' => $this->workspaceAt->id],
        ]);

        $lead = Lead::factory()->create([
            'workspace_id' => $this->workspaceDe->id,
            'assigned_to_user_id' => $seller->id,
        ]);

        $this->service->reassignLead($lead, 'AT');

        $lead->refresh();
        $this->assertEquals($this->workspaceAt->id, $lead->workspace_id);
        $this->assertEquals($seller->id, $lead->assigned_to_user_id);
    }

    #[Test]
    public function it_handles_reassignment_to_switzerland(): void
    {
        $customer = Customer::factory()->create([
            'workspace_id' => $this->workspaceDe->id,
            'country_id' => $this->germany->id,
        ]);

        $this->service->reassignCustomer($customer, 'CH');

        $customer->refresh();
        $this->assertEquals($this->workspaceCh->id, $customer->workspace_id);
        $this->assertEquals($this->switzerland->id, $customer->country_id);
    }
}
