<?php

declare(strict_types=1);

namespace Src\Domain\ContactPartners\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Src\Domain\ContactPartners\Entities\ContactPartner;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<ContactPartner>
 */
class ContactPartnerFactory extends Factory
{
    protected $model = ContactPartner::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'workspace_id' => \Src\Domain\Workspace\Entities\Workspace::factory(),
            'title' => fake()->optional()->jobTitle(),
            'phone' => fake()->optional()->phoneNumber(),
            'email' => fake()->optional()->safeEmail(),
            'fax' => fake()->optional()->phoneNumber(),
            'image_path' => null,
            'user_id' => null,
        ];
    }

    /**
     * Indicate that the contact partner is linked to a user.
     */
    public function withUser(int $userId): static
    {
        return $this->state(fn (array $attributes) => [
            'user_id' => $userId,
        ]);
    }
}
