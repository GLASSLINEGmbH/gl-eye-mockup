<?php

declare(strict_types=1);

namespace Src\Application\Customers\Commands\CreateCustomer;

final readonly class CreateCustomerCommand
{
    public function __construct(
        public int $workspaceId,
        public string $email,
        public ?string $name = null,
        public ?string $company = null,
        public ?string $salutation = null,
        public ?string $phone = null,
        public ?string $mobile = null,
        public ?string $fax = null,
        public ?string $website = null,
        public ?string $taxNumber = null,
        public ?string $vatNumber = null,
        public ?string $vatIdNumber = null,
        public ?int $customerTypeId = null,
        public ?int $industryId = null,
        public ?int $countryId = null,

        public ?string $message = null,
        public ?int $leadId = null,
        // Address data
        public ?string $street = null,
        public ?string $city = null,
        public ?string $postalCode = null,
        public ?string $state = null,
        public ?int $addressCountryId = null,
        // Preference data
        public ?int $paymentTermTypeId = null,
        public ?int $deliveryTermTypeId = null,
        public ?int $shippingMethodTypeId = null,
        public ?string $preferredContactMethod = null,
        // Discounts (subject areas with percentages)
        public ?array $discounts = null,
    ) {}
}
