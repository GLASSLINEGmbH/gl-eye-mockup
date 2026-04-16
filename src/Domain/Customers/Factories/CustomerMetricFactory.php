<?php

declare(strict_types=1);

namespace Src\Domain\Customers\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Src\Domain\Customers\Entities\CustomerMetric;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<CustomerMetric>
 */
class CustomerMetricFactory extends Factory
{
    protected $model = CustomerMetric::class;

    public function definition(): array
    {
        return [
            'customer_id' => \Src\Domain\Customers\Entities\Customer::factory(),
            'total_orders' => fake()->numberBetween(0, 100),
            'total_value' => fake()->randomFloat(2, 0, 100000),
            'credit_limit' => fake()->randomFloat(2, 5000, 50000),
            'last_order_date' => fake()->optional()->date(),
        ];
    }
}
