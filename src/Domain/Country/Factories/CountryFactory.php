<?php

declare(strict_types=1);

namespace Src\Domain\Country\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Src\Domain\Country\Entities\Country;
use Src\Domain\Currency\Entities\Currency;

class CountryFactory extends Factory
{
    protected $model = Country::class;

    public function definition(): array
    {
        return [
            'code' => $this->faker->unique()->countryCode(),
            'name' => $this->faker->country(),
            'locale' => 'en',
            'currency_id' => Currency::factory(),
            'is_active' => true,
        ];
    }
}
