<?php

declare(strict_types=1);

namespace Src\Domain\Customers\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Src\Domain\Customers\Entities\Industry;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<Industry>
 */
class IndustryFactory extends Factory
{
    protected $model = Industry::class;

    public function definition(): array
    {
        return [
            'code' => fake()->unique()->word(),
            'name' => fake()->word(),
            'description' => fake()->sentence(),
            'active' => true,
            'sort_order' => fake()->numberBetween(1, 100),
        ];
    }
}
