<?php

declare(strict_types=1);

namespace Src\Domain\Pricing\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Src\Domain\Catalog\Entities\ProductVariant;
use Src\Domain\Catalog\Entities\UnitOfMeasure;
use Src\Domain\Pricing\Entities\Price;
use Src\Domain\Pricing\Entities\PriceList;

class PriceFactory extends Factory
{
    protected $model = Price::class;

    public function definition(): array
    {
        return [
            'price_list_id' => PriceList::factory(),
            'variant_id' => ProductVariant::factory(),
            'uom_id' => UnitOfMeasure::factory(),
            'amount' => fake()->randomFloat(4, 10, 500),
            'minimum_price' => null,
            'min_quantity' => 1,
            'active' => true,
        ];
    }

    public function withMinimumPrice(?float $minimumPrice = null): static
    {
        return $this->state(fn (array $attributes) => [
            'minimum_price' => $minimumPrice ?? $attributes['amount'],
        ]);
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'active' => false,
        ]);
    }
}
