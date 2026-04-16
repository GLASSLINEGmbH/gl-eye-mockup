<?php

declare(strict_types=1);

namespace Src\Domain\Customers\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Src\Domain\Customers\Entities\ShippingMethodType;

class ShippingMethodTypeFactory extends Factory
{
    protected $model = ShippingMethodType::class;

    public function definition(): array
    {
        return [
            'code' => $this->faker->unique()->lexify('SHIP_???'),
            'name' => $this->faker->words(3, true),
            'active' => true,
        ];
    }
}
