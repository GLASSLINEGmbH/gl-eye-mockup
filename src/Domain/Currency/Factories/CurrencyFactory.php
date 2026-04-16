<?php

declare(strict_types=1);

namespace Src\Domain\Currency\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Src\Domain\Currency\Entities\Currency;

class CurrencyFactory extends Factory
{
    protected $model = Currency::class;

    public function definition(): array
    {
        return [
            'code' => $this->faker->unique()->currencyCode(),
            'name' => $this->faker->currencyCode(),
            'symbol' => '$',
            'decimal_places' => 2,
            'is_active' => true,
        ];
    }
}
