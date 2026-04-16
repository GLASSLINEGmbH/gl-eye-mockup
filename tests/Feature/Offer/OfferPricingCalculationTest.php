<?php

namespace Tests\Feature\Offer;

use Src\Domain\Offer\Entities\Offer;
use Src\Domain\Offer\Entities\OfferItem;
use Tests\TestCase;

class OfferPricingCalculationTest extends TestCase
{
    /** @test */
    public function it_calculates_offer_totals_correctly_with_no_discount()
    {
        // Arrange: Create minimal offer data
        $offer = new Offer;
        $offer->vat_rate = 19.00;
        $offer->global_discount = 0;
        $offer->delivery_cost = 0;
        $offer->packaging_cost = 0;

        // Mock items collection
        $item1 = new OfferItem;
        $item1->quantity = 2;
        $item1->unit_price = 100.00;
        $item1->price_total_net = 200.00;

        $item2 = new OfferItem;
        $item2->quantity = 3;
        $item2->unit_price = 50.00;
        $item2->price_total_net = 150.00;

        // Mock the items relationship
        $offer->setRelation('items', collect([$item1, $item2]));

        // Act: Calculate totals
        $offer->calculateTotals();

        // Assert
        $this->assertEquals(350.00, $offer->subtotal); // 200 + 150
        $this->assertEquals(66.50, $offer->vat); // 350 × 0.19
        $this->assertEquals(416.50, $offer->total); // 350 + 66.50
    }

    /** @test */
    public function it_applies_global_discount_correctly()
    {
        // Arrange
        $offer = new Offer;
        $offer->vat_rate = 19.00;
        $offer->global_discount = 10.00;
        $offer->delivery_cost = 0;
        $offer->packaging_cost = 0;

        $item = new OfferItem;
        $item->price_total_net = 100.00;

        $offer->setRelation('items', collect([$item]));
        $offer->setRelation('customer', null); // No customer discount

        // Act
        $offer->calculateTotals();

        // Assert
        $this->assertEquals(100.00, $offer->subtotal);
        $this->assertEquals(10.00, $offer->global_discount);
        // After 10% discount: 100 - 10 = 90
        // VAT: 90 × 0.19 = 17.10
        // Total: 90 + 17.10 = 107.10
        $this->assertEquals(17.10, $offer->vat);
        $this->assertEquals(107.10, $offer->total);
    }

    /** @test */
    public function it_includes_delivery_and_packaging_costs_in_total()
    {
        // Arrange
        $offer = new Offer;
        $offer->vat_rate = 19.00;
        $offer->global_discount = 0;
        $offer->delivery_cost = 25.00;
        $offer->packaging_cost = 10.00;

        $item = new OfferItem;
        $item->price_total_net = 100.00;

        $offer->setRelation('items', collect([$item]));
        $offer->setRelation('customer', null);

        // Act
        $offer->calculateTotals();

        // Assert
        $this->assertEquals(100.00, $offer->subtotal);
        // Subtotal after discount (no discount) + delivery + packaging
        // 100 + 25 + 10 = 135
        // VAT: 135 × 0.19 = 25.65
        // Total: 135 + 25.65 = 160.65
        $this->assertEquals(25.65, $offer->vat);
        $this->assertEquals(160.65, $offer->total);
    }

    /** @test */
    public function it_applies_customer_discount_from_subject_areas()
    {
        // This test requires the subject_areas relationship to be set up
        // Marking as incomplete for now until we have that migration
        $this->markTestIncomplete('Requires subject_areas migration');
    }
}
