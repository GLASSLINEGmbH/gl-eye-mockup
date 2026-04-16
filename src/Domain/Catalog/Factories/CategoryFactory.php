<?php

declare(strict_types=1);

namespace Src\Domain\Catalog\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Src\Domain\Catalog\Entities\Category;

class CategoryFactory extends Factory
{
    protected $model = Category::class;

    public function definition(): array
    {
        return [
            'name' => 'Category '.fake()->word(),
            'slug' => fake()->unique()->slug(),
            'description' => fake()->sentence(),
            'type' => \Src\Domain\Catalog\Enums\CategoryType::GeneralCategory,
            'parent_id' => null,
            'image_path' => fake()->imageUrl(),
            'sort' => fake()->numberBetween(0, 100),
            'active' => true,
            'translations' => ['en' => ['name' => 'Category English'], 'de' => ['name' => 'Category German']],
        ];
    }
}
