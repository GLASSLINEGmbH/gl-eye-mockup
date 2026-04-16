<?php

declare(strict_types=1);

namespace Tests\Feature\Application\Offer;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery;
use Mockery\MockInterface;
use Src\Application\Offer\Queries\GetAllOffersQuery;
use Src\Application\Offer\QueryHandlers\GetAllOffersHandler;
use Src\Domain\Authorization\Contracts\PermissionResolverInterface;
use Src\Domain\Country\Entities\Country;
use Src\Domain\Offer\Entities\Offer;
use Src\Domain\Users\Entities\User;
use Src\Domain\Workspace\Entities\Workspace;
use Tests\TestCase;

class GetAllOffersQueryTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private Workspace $workspace;

    protected function setUp(): void
    {
        parent::setUp();

        $country = Country::factory()->create();
        $this->workspace = Workspace::factory()->create(['country_id' => $country->id]);
        $this->user = User::factory()->create();
        $this->user->workspaces()->attach($this->workspace);
        $this->user->setActiveWorkspace($this->workspace->id);

        $this->instance(
            PermissionResolverInterface::class,
            Mockery::mock(PermissionResolverInterface::class, function (MockInterface $mock) {
                $mock->shouldReceive('resolve')->andReturn(true);
                $mock->shouldReceive('getAllPermissionsForUser')->andReturn([]);
            })
        );
    }

    // --- Data-only constructor tests (no DB needed) ---

    public function test_query_accepts_sales_stage_filter(): void
    {
        $query = new GetAllOffersQuery(salesStage: 'budget_price_indication');
        $this->assertEquals('budget_price_indication', $query->salesStage);
    }

    public function test_query_accepts_sort_parameter(): void
    {
        $query = new GetAllOffersQuery(sort: 'total_desc');
        $this->assertEquals('total_desc', $query->sort);
    }

    public function test_query_accepts_per_page_parameter(): void
    {
        $query = new GetAllOffersQuery(perPage: 25);
        $this->assertEquals(25, $query->perPage);
    }

    // --- Handler integration tests ---

    public function test_sales_stage_filter_is_applied(): void
    {
        Offer::factory()->create([
            'workspace_id' => $this->workspace->id,
            'user_id' => $this->user->id,
            'sales_stage' => 'budget_price_indication',
            'currency_id' => $this->workspace->country->currency_id,
            'country_id' => $this->workspace->country_id,
        ]);
        Offer::factory()->create([
            'workspace_id' => $this->workspace->id,
            'user_id' => $this->user->id,
            'sales_stage' => 'verbal_order_commitment',
            'currency_id' => $this->workspace->country->currency_id,
            'country_id' => $this->workspace->country_id,
        ]);

        $this->actingAs($this->user);

        $query = new GetAllOffersQuery(
            workspaceId: $this->workspace->id,
            salesStage: 'budget_price_indication',
        );

        $result = app(GetAllOffersHandler::class)->handle($query);

        $this->assertCount(1, $result->items());
        $this->assertEquals('budget_price_indication', $result->items()[0]->sales_stage->value);
    }

    public function test_results_are_paginated(): void
    {
        Offer::factory()->count(30)->create([
            'workspace_id' => $this->workspace->id,
            'user_id' => $this->user->id,
            'currency_id' => $this->workspace->country->currency_id,
            'country_id' => $this->workspace->country_id,
        ]);

        $this->actingAs($this->user);

        $query = new GetAllOffersQuery(workspaceId: $this->workspace->id, perPage: 10);
        $result = app(GetAllOffersHandler::class)->handle($query);

        $this->assertCount(10, $result->items());
        $this->assertEquals(30, $result->total());
    }

    public function test_sort_by_total_desc_is_applied(): void
    {
        $attrs = [
            'workspace_id' => $this->workspace->id,
            'user_id' => $this->user->id,
            'currency_id' => $this->workspace->country->currency_id,
            'country_id' => $this->workspace->country_id,
        ];

        Offer::factory()->create(array_merge($attrs, ['total' => 100]));
        Offer::factory()->create(array_merge($attrs, ['total' => 500]));
        Offer::factory()->create(array_merge($attrs, ['total' => 50]));

        $this->actingAs($this->user);

        $query = new GetAllOffersQuery(workspaceId: $this->workspace->id, sort: 'total_desc');
        $result = app(GetAllOffersHandler::class)->handle($query);

        $items = $result->items();
        $this->assertEquals(500.0, (float) $items[0]->total);
        $this->assertEquals(100.0, (float) $items[1]->total);
    }
}
