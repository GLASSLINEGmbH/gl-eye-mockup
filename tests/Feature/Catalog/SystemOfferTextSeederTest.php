<?php

namespace Tests\Feature\Catalog;

use ReflectionClass;
use Src\Domain\Catalog\Seeders\SystemsAndCategoriesSeeder;
use Tests\TestCase;

class SystemOfferTextSeederTest extends TestCase
{
    public function test_create_simple_system_adds_offer_text_for_approved_balardo_systems(): void
    {
        $seeder = new SystemsAndCategoriesSeeder();
        $reflection = new ReflectionClass($seeder);
        $method = $reflection->getMethod('createSimpleSystem');
        $method->setAccessible(true);

        $core = $method->invoke($seeder, 'balardo-core', 'Balardo Core', 40);
        $hybridLite = $method->invoke($seeder, 'balardo-hybrid-lite', 'Balardo Hybrid Lite', 10);
        $baluga = $method->invoke($seeder, 'baluga-easy', 'Baluga Easy', 10);

        $this->assertStringStartsWith('BALARDO core:', $core['translations']['de']['offer_text']);
        $this->assertStringStartsWith('BALARDO hybrid lite:', $hybridLite['translations']['de']['offer_text']);
        $this->assertArrayNotHasKey('offer_text', $baluga['translations']['de']);
    }
}
