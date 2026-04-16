<?php

declare(strict_types=1);

namespace Src\Domain\Maps\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Src\Domain\Customers\Entities\Customer;
use Src\Domain\Leads\Entities\Lead;
use Src\Domain\Maps\Entities\MapVisit;
use Src\Domain\Maps\Enums\VisitType;
use Src\Domain\Users\Entities\User;

class MapVisitFactory extends Factory
{
    protected $model = MapVisit::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'visitable_type' => Customer::class,
            'visitable_id' => Customer::factory(),
            'visited_at' => fake()->dateTimeBetween('-1 year', 'now'),
            'protocol' => fake()->optional()->paragraph(),
            'external_participants' => fake()->optional()->name().', '.fake()->optional()->name(),
            'industry_id' => null, // Optional, can be set via state or override
            'box_given' => fake()->boolean(30), // 30% chance
            'box_types' => fake()->boolean(30) ? fake()->randomElements(['sample', 'catalog', 'marketing', 'product', 'other'], rand(1, 3)) : [],
            'visit_type' => fake()->randomElement(VisitType::cases()),
        ];
    }

    public function forCustomer(Customer|int $customer): self
    {
        return $this->state(fn (array $attributes) => [
            'visitable_type' => Customer::class,
            'visitable_id' => $customer instanceof Customer ? $customer->id : $customer,
        ]);
    }

    public function forLead(Lead|int $lead): self
    {
        return $this->state(fn (array $attributes) => [
            'visitable_type' => Lead::class,
            'visitable_id' => $lead instanceof Lead ? $lead->id : $lead,
        ]);
    }

    public function withBox(): self
    {
        return $this->state(fn (array $attributes) => [
            'box_given' => true,
            'box_types' => fake()->randomElements(['sample', 'catalog', 'marketing', 'product', 'other'], rand(1, 3)),
        ]);
    }

    public function withoutBox(): self
    {
        return $this->state(fn (array $attributes) => [
            'box_given' => false,
            'box_types' => [],
        ]);
    }
}
