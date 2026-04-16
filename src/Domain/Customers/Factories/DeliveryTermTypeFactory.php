<?php

declare(strict_types=1);

namespace Src\Domain\Customers\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Src\Domain\Customers\Entities\DeliveryTermType;

class DeliveryTermTypeFactory extends Factory
{
    protected $model = DeliveryTermType::class;

    public function definition(): array
    {
        return [
            'code' => $this->faker->unique()->lexify('DEL_???'),
            'name' => $this->faker->words(3, true),
            'active' => true,
        ];
    }
}
