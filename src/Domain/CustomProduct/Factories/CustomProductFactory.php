<?php

declare(strict_types=1);

namespace Src\Domain\CustomProduct\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Src\Domain\CustomProduct\Entities\CustomProduct;

class CustomProductFactory extends Factory
{
    protected $model = CustomProduct::class;

    public function definition(): array
    {
        return [
            'workspace_id' => 1,
            'created_by' => 1,
            'sku' => fake()->unique()->bothify('CUSTOM-####-??'),
            'name' => fake()->words(3, true),
            'description' => fake()->optional()->paragraph(),
            'image_path' => null,
            'unit_price' => fake()->randomFloat(4, 10, 500),
            'uom_id' => 1,
            'active' => true,
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'active' => false,
        ]);
    }

    public function forWorkspace(int $workspaceId): static
    {
        return $this->state(fn (array $attributes) => [
            'workspace_id' => $workspaceId,
        ]);
    }
}
