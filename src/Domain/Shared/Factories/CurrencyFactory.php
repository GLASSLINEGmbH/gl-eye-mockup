<?php

declare(strict_types=1);

namespace Src\Domain\Shared\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Src\Domain\Shared\Entities\Currency;

class CurrencyFactory extends Factory
{
    protected $model = Currency::class;

    public function definition(): array
    {
        return [
            'code' => $this->faker->unique()->currencyCode(),
            'name' => $this->faker->currencyCode(),
            'symbol' => '$',
            'is_active' => true,
        ];
    }
}
