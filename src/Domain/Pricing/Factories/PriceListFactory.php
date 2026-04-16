<?php

declare(strict_types=1);

namespace Src\Domain\Pricing\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Src\Domain\Pricing\Entities\PriceList;
use Src\Domain\Workspace\Entities\Workspace;

class PriceListFactory extends Factory
{
    protected $model = PriceList::class;

    public function definition(): array
    {
        return [
            'workspace_id' => Workspace::factory(),
            'name' => fake()->words(3, true) . ' Price List',
            'currency' => 'EUR',
            'is_default' => false,
            'active' => true,
        ];
    }

    public function default(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_default' => true,
        ]);
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'active' => false,
        ]);
    }
}
