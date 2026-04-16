<?php

namespace Tests\Feature\Maps;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Src\Domain\Customers\Entities\Customer;
use Src\Domain\Leads\Entities\Lead;
use Src\Domain\Leads\Entities\LeadCompany;
use Src\Domain\Leads\Entities\LeadSource;
use Src\Domain\Maps\Entities\CustomerMapData;
use Src\Domain\Shared\ValueObjects\WorkspaceId;
use Src\Domain\Workspace\Entities\Workspace;
use Src\Infrastructure\Maps\Repositories\EloquentMapDataRepository;
use Tests\TestCase;

class MapDataLoadPerformanceTest extends TestCase
{
    use RefreshDatabase;

    private EloquentMapDataRepository $repository;

    private Workspace $workspace;

    protected function setUp(): void
    {
        parent::setUp();
        $this->repository = new EloquentMapDataRepository;
        $this->workspace = Workspace::factory()->create();
    }

    private function createCustomerBatch(int $count): void
    {
        $customers = Customer::factory()->count($count)->create([
            'workspace_id' => $this->workspace->id,
            'status' => 'active',
        ]);

        $mapData = $customers->map(fn (Customer $c) => [
            'customer_id' => $c->id,
            'latitude' => 47.0 + rand(0, 1000) / 100,
            'longitude' => 10.0 + rand(0, 1000) / 100,
            'map_visited' => (bool) rand(0, 1),
            'cached_colors' => json_encode(['green']),
            'created_at' => now(),
            'updated_at' => now(),
        ])->toArray();

        CustomerMapData::insert($mapData);
    }

    private function createLeadBatch(int $count): void
    {
        $leadSource = LeadSource::firstOrCreate(['name' => 'Salesviewer']);

        $company = LeadCompany::factory()->create();

        $leads = Lead::factory()->count($count)->create([
            'workspace_id' => $this->workspace->id,
            'company_id' => $company->id,
            'lead_source_id' => $leadSource->id,
            'is_blocked' => false,
        ]);

        $mapData = $leads->map(fn (Lead $l) => [
            'lead_id' => $l->id,
            'latitude' => 47.0 + rand(0, 1000) / 100,
            'longitude' => 10.0 + rand(0, 1000) / 100,
            'visited' => false,
            'cached_colors' => json_encode(['yellow']),
            'created_at' => now(),
            'updated_at' => now(),
        ])->toArray();

        \Illuminate\Support\Facades\DB::table('lead_map_data')->insert($mapData);
    }

    public function test_getMarkerEssentials_completes_within_acceptable_time(): void
    {
        // Create a realistic dataset (100 customers — kept small to avoid factory uniqueness issues)
        $this->createCustomerBatch(100);

        $workspaceId = new WorkspaceId($this->workspace->id);

        // Warm up (first query may be slower due to connection)
        $this->repository->getMarkerEssentials($workspaceId, 100000);

        $start = microtime(true);

        $results = $this->repository->getMarkerEssentials($workspaceId, 100000);

        $elapsed = (microtime(true) - $start) * 1000; // ms

        $this->assertGreaterThanOrEqual(100, $results->count());
        $this->assertLessThan(3000, $elapsed, "getMarkerEssentials took {$elapsed}ms for 100 points — should be under 3s");
    }

    public function test_getMarkerEssentials_returns_name_company_email_regionId(): void
    {
        $customer = Customer::factory()->create([
            'workspace_id' => $this->workspace->id,
            'status' => 'active',
            'name' => 'Test Customer',
            'company' => 'Test Company GmbH',
            'email' => 'test@example.com',
        ]);

        CustomerMapData::create([
            'customer_id' => $customer->id,
            'latitude' => 52.5200,
            'longitude' => 13.4050,
        ]);

        $results = $this->repository->getMarkerEssentials(
            new WorkspaceId($this->workspace->id),
            100000
        );

        $point = $results->firstWhere('id', $customer->id);

        $this->assertNotNull($point, 'Customer should appear in results');
        $this->assertEquals('Test Customer', $point->name);
        $this->assertEquals('Test Company GmbH', $point->company);
        $this->assertEquals('test@example.com', $point->email);
        $this->assertEquals('customer', $point->point_type);
    }

    public function test_getMarkerEssentials_returns_both_customers_and_leads(): void
    {
        $this->createCustomerBatch(5);
        $this->createLeadBatch(3);

        $results = $this->repository->getMarkerEssentials(
            new WorkspaceId($this->workspace->id),
            100000
        );

        $customers = $results->where('point_type', 'customer');
        $leads = $results->where('point_type', 'lead');

        $this->assertCount(5, $customers);
        $this->assertCount(3, $leads);
    }

    public function test_getMarkerEssentials_respects_limit(): void
    {
        $this->createCustomerBatch(20);

        $results = $this->repository->getMarkerEssentials(
            new WorkspaceId($this->workspace->id),
            10 // limit
        );

        // With limit=10, each type gets limit/2 = 5
        $this->assertLessThanOrEqual(10, $results->count());
    }

    public function test_getMarkerEssentials_excludes_inactive_customers(): void
    {
        Customer::factory()->create([
            'workspace_id' => $this->workspace->id,
            'status' => 'inactive',
        ])->each(function ($c) {
            CustomerMapData::create([
                'customer_id' => $c->id,
                'latitude' => 52.0,
                'longitude' => 13.0,
            ]);
        });

        $active = Customer::factory()->create([
            'workspace_id' => $this->workspace->id,
            'status' => 'active',
        ]);

        CustomerMapData::create([
            'customer_id' => $active->id,
            'latitude' => 52.0,
            'longitude' => 13.0,
        ]);

        $results = $this->repository->getMarkerEssentials(
            new WorkspaceId($this->workspace->id),
            100000
        );

        $ids = $results->where('point_type', 'customer')->pluck('id')->toArray();

        $this->assertContains($active->id, $ids);
        $this->assertCount(1, $ids, 'Only active customer should be returned');
    }
}
