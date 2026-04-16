<?php

namespace Tests\Feature\Offer;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Src\Domain\Offer\Entities\Offer;
use Tests\TestCase;

class FooterTextTest extends TestCase
{
    use RefreshDatabase;

    public function test_footer_text_is_stored_on_offer(): void
    {
        $offer = Offer::factory()->create([
            'footer_text' => null,
        ]);

        $offer->update(['footer_text' => 'Dies ist ein Fusstext für das Angebot.']);
        $offer->refresh();

        $this->assertEquals('Dies ist ein Fusstext für das Angebot.', $offer->footer_text);
    }

    public function test_footer_text_is_nullable(): void
    {
        $offer = Offer::factory()->create([
            'footer_text' => null,
        ]);

        $this->assertNull($offer->footer_text);
    }

    public function test_footer_text_is_exposed_in_offer_resource(): void
    {
        $offer = Offer::factory()->create([
            'footer_text' => 'Test footer content',
        ]);

        $resource = new \Src\Presentation\OfferManagement\Resources\OfferResource($offer);
        $data = $resource->resolve();

        $this->assertArrayHasKey('footer_text', $data);
        $this->assertEquals('Test footer content', $data['footer_text']);
    }
}
