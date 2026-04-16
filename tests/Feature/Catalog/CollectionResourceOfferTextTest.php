<?php

namespace Tests\Feature\Catalog;

use Src\Domain\Catalog\Entities\Collection;
use Src\Presentation\CatalogManagement\Resources\CollectionResource;
use Tests\TestCase;

class CollectionResourceOfferTextTest extends TestCase
{
    public function test_collection_resource_exposes_offer_text_separately_from_description(): void
    {
        $system = new Collection([
            'translations' => [
                'de' => [
                    'name' => 'Balardo Core',
                    'description' => 'Short picker description',
                    'offer_text' => 'Long appendix text',
                ],
                'en' => [
                    'name' => 'Balardo Core',
                    'description' => 'Short picker description',
                    'offer_text' => 'Long appendix text',
                ],
            ],
        ]);

        $data = (new CollectionResource($system))->resolve();

        $this->assertSame('Short picker description', $data['description']['de']);
        $this->assertSame('Long appendix text', $data['offer_text']['de']);
    }
}
