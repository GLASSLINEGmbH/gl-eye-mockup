<?php

declare(strict_types=1);

namespace Tests\Unit\Domain\Offer\Enums;

use Src\Domain\Offer\Enums\OfferSalesStage;
use Tests\TestCase;

class OfferSalesStageTest extends TestCase
{
    public function test_it_returns_the_exact_company_stage_order(): void
    {
        $this->assertSame([
            ['value' => 'budget_price_indication', 'percentage' => 5, 'sort' => 1],
            ['value' => 'offer_created_no_sales_context', 'percentage' => 20, 'sort' => 2],
            ['value' => 'general_contractor_has_order', 'percentage' => 40, 'sort' => 3],
            ['value' => 'executing_company_has_order_no_competition_info', 'percentage' => 50, 'sort' => 4],
            ['value' => 'executing_company_has_order_in_competition', 'percentage' => 60, 'sort' => 5],
            ['value' => 'verbal_order_commitment', 'percentage' => 80, 'sort' => 6],
            ['value' => 'written_order_received', 'percentage' => 100, 'sort' => 7],
        ], array_map(
            fn (OfferSalesStage $stage) => [
                'value' => $stage->value,
                'percentage' => $stage->percentage(),
                'sort' => $stage->sortOrder(),
            ],
            OfferSalesStage::cases()
        ));
    }
}
