<?php

declare(strict_types=1);

namespace Src\Domain\Catalog\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Src\Domain\Catalog\Entities\Product;
use Src\Domain\Catalog\Enums\ProductType;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        return [
            'name' => fake()->words(3, true),
            'slug' => fake()->unique()->slug(),
            'sku_prefix' => fake()->bothify('PROD-??-'),
            'description' => fake()->paragraph(),
            'product_type' => ProductType::Component,
            'active' => true,
            'featured' => false,
            'translations' => ['en' => ['name' => 'Product English'], 'de' => ['name' => 'Product German']],
        ];
    }
}
