<?php

declare(strict_types=1);

namespace Src\Application\Offer\Data;

/**
 * DTO containing all initial data for the offer wizard.
 */
final readonly class OfferWizardInitialDataDTO
{
    public function __construct(
        public ?array $existingOffer,
        public array $contactPartners,
        public array $customers,
        public array $generalCategories,
        public array $systems,
        public array $customerTypes,
        public array $industries,
        public array $countries,
        public array $paymentTerms,
        public array $deliveryTerms,
        public array $shippingMethods,
        public array $termsPackages,
        public array $defaultSettings,
        public int $activeStep,
        public array $systemCategories = [],
        public array $salesStageOptions = [],
    ) {}

    public function toArray(): array
    {
        return [
            'existingOffer' => $this->existingOffer,
            'contactPartners' => $this->contactPartners,
            'customers' => $this->customers,
            'generalCategories' => $this->generalCategories,
            'systems' => $this->systems,
            'customerTypes' => $this->customerTypes,
            'industries' => $this->industries,
            'countries' => $this->countries,
            'paymentTerms' => $this->paymentTerms,
            'deliveryTerms' => $this->deliveryTerms,
            'shippingMethods' => $this->shippingMethods,
            'termsPackages' => $this->termsPackages,
            'defaultSettings' => $this->defaultSettings,
            'activeStep' => $this->activeStep,
            'systemCategories' => $this->systemCategories,
            'salesStageOptions' => $this->salesStageOptions,
        ];
    }
}
