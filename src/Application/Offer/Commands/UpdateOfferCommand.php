<?php

declare(strict_types=1);

namespace Src\Application\Offer\Commands;

use Src\Application\Bus\Command;

final readonly class UpdateOfferCommand extends Command
{
    public function __construct(
        public int $offerId,
        public ?int $customerId = null,
        public ?int $countryId = null,
        public ?int $currencyId = null,
        public ?int $priceListId = null,
        public ?int $systemId = null,
        public ?string $title = null,
        public ?string $salesStage = null,
        public ?float $vatRate = null,
        public ?float $globalDiscount = null,
        public ?string $notes = null,
        public ?string $validUntil = null,
        public ?array $contactPartnerIds = null,
        public ?int $paymentTermTypeId = null,
        public ?int $deliveryTermTypeId = null,
        public ?int $shippingMethodTypeId = null,
        public ?float $packagingCost = null,
        public ?float $deliveryCost = null,

        public ?int $currentStep = null,
    ) {}
}
