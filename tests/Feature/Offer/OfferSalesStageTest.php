<?php

declare(strict_types=1);

namespace Tests\Feature\Offer;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Src\Domain\Offer\Entities\Offer;
use Src\Domain\Offer\Enums\OfferSalesStage;
use Src\Presentation\OfferManagement\Resources\OfferResource;
use Tests\TestCase;

class OfferSalesStageTest extends TestCase
{
    use RefreshDatabase;

    public function test_offer_resource_exposes_sales_stage_metadata(): void
    {
        $offer = Offer::factory()->create([
            'sales_stage' => OfferSalesStage::VerbalOrderCommitment,
        ]);

        $resource = new OfferResource($offer);
        $data = $resource->resolve();

        $this->assertSame(OfferSalesStage::VerbalOrderCommitment->value, $data['sales_stage']);
        $this->assertSame('Verbal order commitment', $data['sales_stage_label']);
        $this->assertSame(80, $data['sales_stage_percentage']);
        $this->assertSame(6, $data['sales_stage_sort_order']);
    }

    public function test_offer_sales_stage_enum_returns_exact_company_order(): void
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
