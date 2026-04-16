<?php

declare(strict_types=1);

namespace Src\Domain\Catalog\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Src\Domain\Catalog\Entities\Category;
use Src\Domain\Catalog\Entities\Collection;
use Src\Domain\Catalog\Enums\CollectionType;

class CollectionFactory extends Factory
{
    protected $model = Collection::class;

    public function definition(): array
    {
        return [
            'name' => 'System '.fake()->word(),
            'slug' => fake()->unique()->slug(),
            'description' => fake()->sentence(),
            'type' => CollectionType::System,
            'category_id' => Category::factory(),
            'image_path' => fake()->imageUrl(),
            'sort' => fake()->numberBetween(0, 100),
            'active' => true,
            'featured' => false,
            'translations' => ['en' => ['name' => 'System English'], 'de' => ['name' => 'System German']],
        ];
    }
}
