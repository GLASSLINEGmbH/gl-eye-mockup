<?php

declare(strict_types=1);

namespace Tests\Unit\Domain\Offer;

use DomainException;
use Src\Domain\Offer\Entities\Offer;
use Src\Domain\Offer\Enums\OfferSalesStage;
use Tests\TestCase;

class OfferSalesStageProgressionTest extends TestCase
{
    public function test_new_offer_defaults_to_budget_price_indication_when_stage_is_missing(): void
    {
        $offer = new Offer;

        $offer->initializeSalesStage();

        $this->assertSame(OfferSalesStage::BudgetPriceIndication, $offer->sales_stage);
    }

    public function test_sending_a_budget_offer_advances_it_to_offer_created_stage(): void
    {
        $offer = new Offer;
        $offer->sales_stage = OfferSalesStage::BudgetPriceIndication;

        $offer->advanceSalesStageOnSend();

        $this->assertSame(OfferSalesStage::OfferCreatedNoSalesContext, $offer->sales_stage);
    }

    public function test_sending_does_not_override_a_manually_advanced_sales_stage(): void
    {
        $offer = new Offer;
        $offer->sales_stage = OfferSalesStage::ExecutingCompanyHasOrderInCompetition;

        $offer->advanceSalesStageOnSend();

        $this->assertSame(OfferSalesStage::ExecutingCompanyHasOrderInCompetition, $offer->sales_stage);
    }

    public function test_offer_rejects_backward_sales_stage_changes(): void
    {
        $offer = new Offer;
        $offer->sales_stage = OfferSalesStage::VerbalOrderCommitment;

        $this->expectException(DomainException::class);
        $this->expectExceptionMessage('Sales stage cannot move backwards.');

        $offer->changeSalesStage(OfferSalesStage::OfferCreatedNoSalesContext);
    }

    public function test_offer_allows_forward_sales_stage_changes(): void
    {
        $offer = new Offer;
        $offer->sales_stage = OfferSalesStage::OfferCreatedNoSalesContext;

        $offer->changeSalesStage(OfferSalesStage::GeneralContractorHasOrder);

        $this->assertSame(OfferSalesStage::GeneralContractorHasOrder, $offer->sales_stage);
    }
}
