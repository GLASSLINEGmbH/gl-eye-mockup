<?php

declare(strict_types=1);

namespace Src\Domain\Leads\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Src\Domain\Leads\Entities\LeadCompany;

class LeadCompanyFactory extends Factory
{
    protected $model = LeadCompany::class;

    public function definition(): array
    {
        return [
            'fingerprint' => $this->faker->unique()->sha256(),
            'name' => $this->faker->company(),
            'street' => $this->faker->streetAddress(),
            'city' => $this->faker->city(),
            'zip' => $this->faker->postcode(),
            'state' => $this->faker->state(),
            'state_code' => $this->faker->stateAbbr(),
            'country' => $this->faker->country(),
            'country_code' => $this->faker->countryCode(),
            'country_code3' => $this->faker->countryISOAlpha3(),
            'phone_code' => '+49',
            'website' => $this->faker->url(),
            'sector' => $this->faker->word(),
            'intro' => $this->faker->paragraph(),
            'xing_url' => $this->faker->url(),
            'linkedin_url' => $this->faker->url(),
            'card_url' => $this->faker->url(),
            'is_customer' => false,
            'is_favorite' => false,
            'is_competitor' => false,
            'notes' => $this->faker->sentence(),
        ];
    }
}
