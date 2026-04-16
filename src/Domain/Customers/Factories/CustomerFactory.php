<?php

declare(strict_types=1);

namespace Src\Domain\Customers\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Src\Domain\Customers\Entities\Customer;
use Src\Domain\Customers\Enums\CustomerStatus;
use Src\Domain\Customers\Enums\Salutation;

class CustomerFactory extends Factory
{
    protected $model = Customer::class;

    public function definition(): array
    {
        return [
            'workspace_id' => \Src\Domain\Workspace\Entities\Workspace::factory(),
            'email' => fake()->unique()->userName().'+'.time().rand(1000, 9999).'@example.com',
            'name' => fake()->name(),
            'company' => fake()->company(),
            'salutation' => fake()->randomElement(Salutation::cases()),
            'phone' => fake()->phoneNumber(),
            'mobile' => fake()->phoneNumber(),
            'fax' => fake()->optional()->phoneNumber(),
            'website' => fake()->optional()->url(),
            'tax_number' => fake()->optional()->numerify('TAX-########'),
            'vat_number' => fake()->optional()->bothify('??########'),
            'vat_id_number' => fake()->optional()->bothify('VAT??########'),
            'message' => fake()->optional()->sentence(),
            'status' => CustomerStatus::Active,
            'customer_type_id' => null,
            'industry_id' => null,
            'country_id' => \Src\Domain\Country\Entities\Country::factory(),
            'lead_id' => null,
        ];
    }

    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => CustomerStatus::Active,
        ]);
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => CustomerStatus::Inactive,
        ]);
    }

    public function archived(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => CustomerStatus::Archived,
        ]);
    }
}
