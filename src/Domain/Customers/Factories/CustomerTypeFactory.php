<?php

declare(strict_types=1);

namespace Src\Domain\Customers\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Src\Domain\Customers\Entities\CustomerType;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<CustomerType>
 */
class CustomerTypeFactory extends Factory
{
    protected $model = CustomerType::class;

    public function definition(): array
    {
        return [
            'code' => fake()->unique()->word(),
            'name' => fake()->word(),
            'description' => fake()->sentence(),
            'active' => true,
            'sort_order' => fake()->numberBetween(0, 50),
        ];
    }
}
