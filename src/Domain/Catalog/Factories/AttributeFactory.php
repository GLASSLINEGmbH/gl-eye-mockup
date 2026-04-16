<?php

declare(strict_types=1);

namespace Src\Domain\Catalog\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Src\Domain\Catalog\Entities\Attribute;
use Src\Domain\Catalog\Enums\AttributeType;

class AttributeFactory extends Factory
{
    protected $model = Attribute::class;

    public function definition(): array
    {
        return [
            'code' => fake()->unique()->slug(),
            'name' => 'Attribute '.fake()->word(),
            'type' => AttributeType::String,
            'unit' => null,
            'config_json' => null,
            'validation_rules' => null,
            'visibility_rules' => null,
            'filterable' => true,
            'active' => true,
            'translations' => [
                'en' => ['name' => 'Attribute English'],
                'de' => ['name' => 'Attribute German'],
            ],
        ];
    }
}
