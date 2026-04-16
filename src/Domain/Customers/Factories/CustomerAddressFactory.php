<?php

declare(strict_types=1);

namespace Src\Domain\Customers\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Src\Domain\Customers\Entities\CustomerAddress;
use Src\Domain\Customers\Enums\AddressType;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<CustomerAddress>
 */
class CustomerAddressFactory extends Factory
{
    protected $model = CustomerAddress::class;

    public function definition(): array
    {
        return [
            'customer_id' => \Src\Domain\Customers\Entities\Customer::factory(),
            'address_type' => AddressType::Both,
            'street' => fake()->streetAddress(),
            'city' => fake()->city(),
            'state' => fake()->state(),
            'postal_code' => fake()->postcode(),
            'country_id' => 1,
            'is_default' => true,
        ];
    }
}
