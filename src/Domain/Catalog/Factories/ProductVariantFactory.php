<?php

declare(strict_types=1);

namespace Src\Domain\Catalog\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Src\Domain\Catalog\Entities\Product;
use Src\Domain\Catalog\Entities\ProductVariant;
use Src\Domain\Catalog\Entities\UnitOfMeasure;

class ProductVariantFactory extends Factory
{
    protected $model = ProductVariant::class;

    public function definition(): array
    {
        return [
            'product_id' => Product::factory(),
            'sku' => fake()->unique()->bothify('SKU-####-????'),
            'slug' => fake()->unique()->slug(),
            'name' => fake()->words(3, true),
            'uom_id' => UnitOfMeasure::factory(),
            'active' => true,
            'sort' => fake()->numberBetween(0, 100),
            'length' => fake()->randomFloat(2, 10, 5000),
            'width' => fake()->randomFloat(2, 10, 1000),
            'height' => fake()->randomFloat(2, 10, 1000),
            'weight' => fake()->randomFloat(2, 0.1, 100),
            'translations' => ['en' => ['name' => 'Variant English'], 'de' => ['name' => 'Variant German']],
        ];
    }
}
