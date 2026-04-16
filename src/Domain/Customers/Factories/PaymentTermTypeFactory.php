<?php

declare(strict_types=1);

namespace Src\Domain\Customers\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Src\Domain\Customers\Entities\PaymentTermType;

class PaymentTermTypeFactory extends Factory
{
    protected $model = PaymentTermType::class;

    public function definition(): array
    {
        return [
            'code' => $this->faker->unique()->lexify('PAY_???'),
            'name' => $this->faker->words(3, true),
            'days' => $this->faker->numberBetween(0, 90),
            'active' => true,
        ];
    }
}
