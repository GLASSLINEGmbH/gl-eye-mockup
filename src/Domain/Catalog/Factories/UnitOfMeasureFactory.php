<?php

declare(strict_types=1);

namespace Src\Domain\Catalog\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Src\Domain\Catalog\Entities\UnitOfMeasure;

class UnitOfMeasureFactory extends Factory
{
    protected $model = UnitOfMeasure::class;

    public function definition(): array
    {
        return [
            'code' => fake()->unique()->word(),
            'symbol' => fake()->randomElement(['kg', 'm', 'pcs', 'l']),
            'conversion_factor' => 1.0,
            'active' => true,
            'translations' => ['en' => ['name' => 'Unit'], 'de' => ['name' => 'Einheit']],
        ];
    }
}
