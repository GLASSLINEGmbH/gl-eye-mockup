<?php

declare(strict_types=1);

namespace Src\Application\Customers\Commands\UpdateCustomer;

use Illuminate\Support\Facades\DB;
use Src\Domain\Customers\Entities\Customer;
use Src\Domain\Customers\Enums\Salutation;
use Src\Domain\Customers\Exceptions\CustomerNotFoundException;
use Src\Domain\Customers\Repositories\CustomerRepositoryInterface;

final readonly class UpdateCustomerHandler
{
    public function __construct(
        private CustomerRepositoryInterface $customerRepository
    ) {}

    public function handle(UpdateCustomerCommand $command): Customer
    {
        return DB::transaction(function () use ($command) {
            $customer = $this->customerRepository->findById($command->customerId);

            if (! $customer) {
                throw CustomerNotFoundException::withId($command->customerId);
            }

            // Update main customer fields
            if ($command->email !== null) {
                $customer->email = $command->email;
            }
            if ($command->name !== null) {
                $customer->name = $command->name;
            }
            if ($command->company !== null) {
                $customer->company = $command->company;
            }
            if ($command->salutation !== null) {
                $customer->salutation = Salutation::from($command->salutation);
            }
            if ($command->phone !== null) {
                $customer->phone = $command->phone;
            }
            if ($command->mobile !== null) {
                $customer->mobile = $command->mobile;
            }
            if ($command->fax !== null) {
                $customer->fax = $command->fax;
            }
            if ($command->website !== null) {
                $customer->website = $command->website;
            }
            if ($command->taxNumber !== null) {
                $customer->tax_number = $command->taxNumber;
            }
            if ($command->vatNumber !== null) {
                $customer->vat_number = $command->vatNumber;
            }
            if ($command->vatIdNumber !== null) {
                $customer->vat_id_number = $command->vatIdNumber;
            }
            if ($command->customerTypeId !== null) {
                $customer->customer_type_id = $command->customerTypeId;
            }
            if ($command->industryId !== null) {
                $customer->industry_id = $command->industryId;
            }
            if ($command->countryId !== null) {
                $customer->country_id = $command->countryId;
            }
            if ($command->paymentTermTypeId !== null) {
                $customer->payment_term_type_id = $command->paymentTermTypeId;
            }
            if ($command->deliveryTermTypeId !== null) {
                $customer->delivery_term_type_id = $command->deliveryTermTypeId;
            }
            if ($command->shippingMethodTypeId !== null) {
                $customer->shipping_method_type_id = $command->shippingMethodTypeId;
            }
            if ($command->message !== null) {
                $customer->message = $command->message;
            }

            // Update discounts if provided
            if ($command->discounts !== null && is_array($command->discounts)) {
                $customer->discounts = $command->discounts;
            }

            $this->customerRepository->save($customer);

            // Update or create address
            if ($this->hasAddressData($command)) {
                $this->updateOrCreateAddress($customer, $command);

                // Re-geocode the customer since address changed
                \Src\Infrastructure\Maps\Jobs\GeocodeCustomerAddressJob::dispatch($customer->id, force: true);
            }

            // Update or create preference (only for preferred_contact_method now)
            if ($this->hasPreferenceData($command)) {
                $this->updateOrCreatePreference($customer, $command);
            }

            return $customer->fresh(['addresses', 'preference']);
        });
    }

    private function hasAddressData(UpdateCustomerCommand $command): bool
    {
        return $command->street !== null
            || $command->city !== null
            || $command->postalCode !== null
            || $command->state !== null
            || $command->addressCountryId !== null;
    }

    private function updateOrCreateAddress(Customer $customer, UpdateCustomerCommand $command): void
    {
        $addressData = array_filter([
            'street' => $command->street,
            'city' => $command->city,
            'postal_code' => $command->postalCode,
            'state' => $command->state,
            'country_id' => $command->addressCountryId ?? $command->countryId,
            'address_type' => 'both',
        ], fn ($value) => $value !== null);

        $customer->addresses()->updateOrCreate(
            ['is_default' => true],
            $addressData
        );
    }

    private function hasPreferenceData(UpdateCustomerCommand $command): bool
    {
        return $command->preferredContactMethod !== null;
    }

    private function updateOrCreatePreference(Customer $customer, UpdateCustomerCommand $command): void
    {
        // Only handle preferred_contact_method now
        // Individual terms come from the package
        $preferenceData = [];

        if ($command->preferredContactMethod !== null) {
            $preferenceData['preferred_contact_method'] = $command->preferredContactMethod;
        }

        if (! empty($preferenceData)) {
            $customer->preference()->updateOrCreate(
                ['customer_id' => $customer->id],
                $preferenceData
            );
        }
    }
}
