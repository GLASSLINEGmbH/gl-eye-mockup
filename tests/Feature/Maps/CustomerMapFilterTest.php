<?php

namespace Tests\Feature\Maps;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Src\Domain\Customers\Entities\Customer;
use Src\Domain\Customers\Enums\CustomerStatus;
use Src\Domain\Maps\Entities\CustomerMapData;
use Src\Domain\Shared\ValueObjects\WorkspaceId;
use Src\Domain\Workspace\Entities\Workspace;
use Src\Infrastructure\Maps\Repositories\EloquentMapDataRepository;
use Tests\TestCase;

class CustomerMapFilterTest extends TestCase
{
    use RefreshDatabase;

    private EloquentMapDataRepository $repository;
    private Workspace $workspace;

    protected function setUp(): void
    {
        parent::setUp();
        $this->repository = new EloquentMapDataRepository();
        $this->workspace = Workspace::factory()->create();
    }

    private function createCustomerWithMapData(array $customerOverrides = [], array $mapOverrides = []): Customer
    {
        $customer = Customer::factory()->create(array_merge([
            'workspace_id' => $this->workspace->id,
        ], $customerOverrides));

        CustomerMapData::create(array_merge([
            'customer_id' => $customer->id,
            'latitude' => 47.0 + rand(0, 100) / 100,
            'longitude' => 15.0 + rand(0, 100) / 100,
        ], $mapOverrides));

        return $customer;
    }

    /**
     * Test that inactive customers are excluded from map data.
     */
    public function test_inactive_customers_are_excluded_from_map_data(): void
    {
        $activeCustomer = $this->createCustomerWithMapData([
            'status' => CustomerStatus::Active,
        ]);

        $inactiveCustomer = $this->createCustomerWithMapData([
            'status' => CustomerStatus::Inactive,
        ]);

        $results = $this->repository->getCustomersWithCoordinates(
            new WorkspaceId($this->workspace->id)
        );

        $customerIds = $results->pluck('id')->toArray();

        $this->assertContains($activeCustomer->id, $customerIds, 'Active customer should appear on map');
        $this->assertNotContains($inactiveCustomer->id, $customerIds, 'Inactive customer should be hidden from map');
    }

    /**
     * Test that archived customers are excluded from map data.
     */
    public function test_archived_customers_are_excluded_from_map_data(): void
    {
        $archivedCustomer = $this->createCustomerWithMapData([
            'status' => CustomerStatus::Archived,
        ]);

        $results = $this->repository->getCustomersWithCoordinates(
            new WorkspaceId($this->workspace->id)
        );

        $customerIds = $results->pluck('id')->toArray();

        $this->assertNotContains($archivedCustomer->id, $customerIds, 'Archived customer should be hidden from map');
    }

    /**
     * Test that inactive customers are excluded from total count.
     */
    public function test_inactive_customers_excluded_from_total_count(): void
    {
        $this->createCustomerWithMapData([
            'status' => CustomerStatus::Active,
        ]);

        $this->createCustomerWithMapData([
            'status' => CustomerStatus::Inactive,
        ]);

        $count = $this->repository->getTotalCustomersWithCoordinatesCount(
            new WorkspaceId($this->workspace->id)
        );

        $this->assertEquals(1, $count, 'Only active customers should be counted');
    }
}
