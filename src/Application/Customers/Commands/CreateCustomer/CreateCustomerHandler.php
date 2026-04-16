<?php

declare(strict_types=1);

namespace Src\Application\Customers\Commands\CreateCustomer;

use Illuminate\Support\Facades\DB;
use Src\Domain\Customers\Entities\Customer;
use Src\Domain\Customers\Entities\CustomerAddress;
use Src\Domain\Customers\Entities\CustomerPreference;
use Src\Domain\Customers\Enums\CustomerStatus;
use Src\Domain\Customers\Enums\Salutation;
use Src\Domain\Customers\Repositories\CustomerRepositoryInterface;

final readonly class CreateCustomerHandler
{
    public function __construct(
        private CustomerRepositoryInterface $customerRepository
    ) {}

    public function handle(CreateCustomerCommand $command): Customer
    {
        return DB::transaction(function () use ($command) {
            // Fetch workspace to get country_id
            $workspace = \Src\Domain\Workspace\Entities\Workspace::find($command->workspaceId);

            // 1. Create main customer
            $customer = new Customer([
                'workspace_id' => $command->workspaceId,
                'email' => $command->email,
                'name' => $command->name,
                'company' => $command->company,
                'salutation' => $command->salutation ? Salutation::from($command->salutation) : null,
                'phone' => $command->phone,
                'mobile' => $command->mobile,
                'fax' => $command->fax,
                'website' => $command->website,
                'tax_number' => $command->taxNumber,
                'vat_number' => $command->vatNumber,
                'vat_id_number' => $command->vatIdNumber,
                'customer_type_id' => $command->customerTypeId,
                'industry_id' => $command->industryId,
                'country_id' => $workspace?->country_id ?? $command->countryId, // Enforce workspace country
                'payment_term_type_id' => $command->paymentTermTypeId,
                'delivery_term_type_id' => $command->deliveryTermTypeId,
                'shipping_method_type_id' => $command->shippingMethodTypeId,
                'message' => $command->message,
                'lead_id' => $command->leadId,
                'status' => CustomerStatus::Active,
                'discounts' => $command->discounts,
            ]);

            $this->customerRepository->save($customer);

            // 2. Create address if provided
            if ($this->hasAddressData($command)) {
                $this->createAddress($customer, $command);
            }

            // 3. Create preferences if provided
            if ($this->hasPreferenceData($command)) {
                $this->createPreference($customer, $command);
            }

            // 4. Dispatch geocoding job if address was created
            if ($this->hasAddressData($command)) {
                \Src\Infrastructure\Maps\Jobs\GeocodeCustomerAddressJob::dispatch($customer->id);
            }

            return $customer->fresh(['addresses', 'preference']);
        });
    }

    private function hasAddressData(CreateCustomerCommand $command): bool
    {
        return $command->street || $command->city || $command->postalCode;
    }

    private function createAddress(Customer $customer, CreateCustomerCommand $command): void
    {
        CustomerAddress::create([
            'customer_id' => $customer->id,
            'address_type' => 'both',
            'street' => $command->street,
            'city' => $command->city,
            'postal_code' => $command->postalCode,
            'state' => $command->state,
            'country_id' => $command->addressCountryId ?? $customer->country_id,
            'is_default' => true,
        ]);
    }

    private function hasPreferenceData(CreateCustomerCommand $command): bool
    {
        return $command->preferredContactMethod !== null;
    }

    private function createPreference(Customer $customer, CreateCustomerCommand $command): void
    {
        CustomerPreference::create([
            'customer_id' => $customer->id,
            'preferred_contact_method' => $command->preferredContactMethod,
        ]);
    }
}
