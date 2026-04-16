<?php

namespace Src\Application\TermsPackages\Data;

use Illuminate\Support\Collection;

final readonly class TermsPackagesInitialDataDTO
{
    public function __construct(
        public Collection $packages,
        public Collection $paymentTerms,
        public Collection $deliveryTerms,
        public Collection $shippingMethods,
    ) {}
}
