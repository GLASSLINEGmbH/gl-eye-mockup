<?php

declare(strict_types=1);

namespace Src\Domain\Workspace\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Src\Domain\Country\Entities\Country;
use Src\Domain\Workspace\Entities\Workspace;

class WorkspaceFactory extends Factory
{
    protected $model = Workspace::class;

    public function definition(): array
    {
        $name = $this->faker->unique()->country();

        return [
            'name' => $name,
            'slug' => strtolower($this->faker->unique()->slug()),
            'country_id' => Country::factory(),
            'is_active' => true,
        ];
    }
}
