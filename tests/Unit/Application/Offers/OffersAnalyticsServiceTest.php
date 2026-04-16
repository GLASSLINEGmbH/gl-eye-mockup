<?php

declare(strict_types=1);

namespace Tests\Unit\Application\Offers;

use Illuminate\Support\Collection;
use Mockery;
use Src\Application\Offers\Services\OffersAnalyticsService;
use Src\Domain\Analytics\ValueObjects\DateRange;
use Src\Domain\Offer\Repositories\OfferRepositoryInterface;
use Tests\TestCase;

class OffersAnalyticsServiceTest extends TestCase
{
    public function test_it_formats_sales_stage_distribution_from_enum_metadata(): void
    {
        $repository = Mockery::mock(OfferRepositoryInterface::class);
        $service = new OffersAnalyticsService($repository);
        $range = new DateRange(now()->subDays(7), now());

        $repository->shouldReceive('getOffersTrend')
            ->once()
            ->andReturn(collect());

        $repository->shouldReceive('getStatusDistribution')
            ->once()
            ->andReturn(new Collection([
                (object) ['sales_stage' => 'budget_price_indication', 'count' => 2],
                (object) ['sales_stage' => 'written_order_received', 'count' => 1],
            ]));

        $repository->shouldReceive('getAnalyticsSummary')
            ->once()
            ->andReturn([
                'total_offers' => 3,
                'sent_offers' => 2,
                'viewed_offers' => 1,
                'accepted_offers' => 1,
            ]);

        $data = $service->getChartData($range);

        $this->assertSame([
            [
                'salesStage' => 'budget_price_indication',
                'count' => 2,
                'label' => 'Budget offer / price indication',
                'percentage' => 5,
                'sortOrder' => 1,
            ],
            [
                'salesStage' => 'written_order_received',
                'count' => 1,
                'label' => 'Written order received',
                'percentage' => 100,
                'sortOrder' => 7,
            ],
        ], $data['statusDistribution']);
    }

    public function test_it_formats_trends_using_written_order_received_as_closed_business(): void
    {
        $repository = Mockery::mock(OfferRepositoryInterface::class);
        $service = new OffersAnalyticsService($repository);
        $range = new DateRange(now()->subDays(7), now());

        $repository->shouldReceive('getOffersTrend')
            ->once()
            ->andReturn(new Collection([
                (object) ['date' => '2026-03-10', 'status' => 'draft', 'sales_stage' => null, 'count' => 1, 'total_value' => 1000],
                (object) ['date' => '2026-03-10', 'status' => 'sent', 'sales_stage' => 'written_order_received', 'count' => 2, 'total_value' => 2000],
            ]));

        $repository->shouldReceive('getStatusDistribution')
            ->once()
            ->andReturn(collect());

        $repository->shouldReceive('getAnalyticsSummary')
            ->once()
            ->andReturn([
                'total_offers' => 3,
                'sent_offers' => 2,
                'viewed_offers' => 1,
                'accepted_offers' => 2,
            ]);

        $data = $service->getChartData($range);

        $this->assertSame([[
            'date' => '2026-03-10',
            'created' => 3,
            'sent' => 2,
            'writtenOrderReceived' => 2,
        ]], $data['offersTrend']);

        $this->assertSame([[
            'date' => '2026-03-10',
            'revenue' => 2000.0,
        ]], $data['revenueTrend']);
    }
}
