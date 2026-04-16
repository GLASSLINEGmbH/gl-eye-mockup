<?php

namespace Tests\Feature\Analytics;

use Src\Domain\Maps\Entities\SellerPerformance;
use Tests\TestCase;

class SellerProtocolCountTest extends TestCase
{
    public function test_seller_performance_includes_participated_visits(): void
    {
        $seller = new SellerPerformance(
            userId: 1,
            userName: 'Test Seller',
            totalVisits: 10,
            uniqueLocationsVisited: 5,
            boxesDistributed: 3,
            noteCompletionRate: 60.0,
            customerVisits: 7,
            leadVisits: 3,
            visitFrequency: 2.0,
            lastVisitDate: '2026-01-15',
            territoryCoveragePercentage: 45.0,
            participatedVisits: 6
        );

        $array = $seller->toArray();

        $this->assertArrayHasKey('participatedVisits', $array);
        $this->assertEquals(6, $array['participatedVisits']);
    }

    public function test_seller_performance_participated_visits_defaults_to_zero(): void
    {
        $seller = new SellerPerformance(
            userId: 1,
            userName: 'Test Seller',
            totalVisits: 10,
            uniqueLocationsVisited: 5,
            boxesDistributed: 3,
            noteCompletionRate: 60.0,
            customerVisits: 7,
            leadVisits: 3,
            visitFrequency: 2.0,
            lastVisitDate: null,
            territoryCoveragePercentage: 0.0
        );

        $array = $seller->toArray();

        $this->assertArrayHasKey('participatedVisits', $array);
        $this->assertEquals(0, $array['participatedVisits']);
    }
}
