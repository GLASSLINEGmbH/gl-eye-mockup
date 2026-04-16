<?php

declare(strict_types=1);

namespace Src\Domain\Offer\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Src\Domain\Country\Entities\Country;
use Src\Domain\Currency\Entities\Currency;
use Src\Domain\Customers\Entities\Customer;
use Src\Domain\Offer\Entities\Offer;
use Src\Domain\Offer\Enums\OfferSalesStage;
use Src\Domain\Offer\Enums\OfferStatus;
use Src\Domain\Users\Entities\User;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<Offer>
 */
class OfferFactory extends Factory
{
    protected $model = Offer::class;

    public function definition(): array
    {
        return [
            'offer_no' => 'OFF-'.fake()->unique()->numberBetween(1000, 9999),
            'workspace_id' => \Src\Domain\Workspace\Entities\Workspace::factory(),
            'country_id' => Country::factory(),
            'currency_id' => Currency::factory(),
            'customer_id' => function (array $attributes) {
                return Customer::factory()->create([
                    'workspace_id' => $attributes['workspace_id'],
                ])->id;
            },
            'user_id' => User::factory(),
            'title' => fake()->sentence(3),
            'status' => OfferStatus::Draft,
            'sales_stage' => fake()->optional()->randomElement(OfferSalesStage::cases()),
            'vat_rate' => 19.0,
            'subtotal' => 1000.0,
            'vat' => 190.0,
            'total' => 1190.0,
            'current_step' => 1,
            'valid_until' => now()->addDays(30),
        ];
    }

    /**
     * State: offer has been sent, PDF confirmed, and all wizard steps completed.
     */
    public function confirmed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => OfferStatus::Sent,
            'current_step' => 5,
            'pdf_preview_confirmed_at' => now()->subDays(fake()->numberBetween(1, 30)),
            'confirmed_by' => $attributes['user_id'],
        ]);
    }
}
