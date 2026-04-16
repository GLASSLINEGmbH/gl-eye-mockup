<?php

declare(strict_types=1);

namespace Src\Domain\Users\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Src\Domain\Users\Entities\User;
use Src\Domain\Users\Enums\UserStatus;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<User>
 */
class UserFactory extends Factory
{
    protected $model = User::class;

    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            // Core Identity
            'name' => fake()->firstName(),
            'last_name' => fake()->lastName(),
            'email' => fake()->unique()->safeEmail(),
            'password' => static::$password ??= Hash::make('password'),
            'email_verified_at' => now(),

            // Profile
            'avatar' => null,
            'position' => fake()->optional()->jobTitle(),
            'lang' => 'de',
            'status' => UserStatus::Active,

            // Contact
            'phone' => fake()->optional()->phoneNumber(),
            'mobile' => fake()->optional()->phoneNumber(),
            'internal_extension' => fake()->optional()->numerify('###'),

            // Activity
            'last_login_at' => fake()->optional()->dateTimeBetween('-1 month', 'now'),
            'last_login_ip' => fake()->optional()->ipv4(),
            'login_count' => fake()->numberBetween(0, 100),
            'last_activity_at' => fake()->optional()->dateTimeBetween('-1 week', 'now'),

            // Preferences
            'receive_notifications' => true,
            'notification_preferences' => null,
            'preferences' => null,

            // ERP
            'erp_id' => null,

            // Relationships
            'department_id' => null,

            // Metadata
            'created_ip' => fake()->optional()->ipv4(),
            'last_profile_update_at' => fake()->optional()->dateTimeBetween('-1 year', 'now'),

            'remember_token' => \Illuminate\Support\Str::random(10),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    /**
     * Indicate that the user is inactive.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => UserStatus::Inactive,
        ]);
    }

    /**
     * Indicate that the model does not have two-factor authentication configured.
     */
    public function withoutTwoFactor(): static
    {
        return $this->state(fn (array $attributes) => [
            'two_factor_secret' => null,
            'two_factor_recovery_codes' => null,
            'two_factor_confirmed_at' => null,
        ]);
    }
}
