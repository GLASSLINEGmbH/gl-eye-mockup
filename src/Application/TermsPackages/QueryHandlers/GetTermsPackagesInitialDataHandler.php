<?php

namespace Src\Application\TermsPackages\QueryHandlers;

use Src\Application\TermsPackages\Data\TermsPackagesInitialDataDTO;
use Src\Application\TermsPackages\Queries\GetTermsPackagesInitialDataQuery;
use Src\Application\TermsPackages\Services\TermsPackagesService;

final class GetTermsPackagesInitialDataHandler
{
    public function __construct(
        private TermsPackagesService $termsPackagesService
    ) {}

    public function handle(GetTermsPackagesInitialDataQuery $query): TermsPackagesInitialDataDTO
    {
        $packages = $this->termsPackagesService->getPackagesForWorkspace($query->workspaceId);
        $defaultPackage = $packages->first(fn ($p) => $p->is_default) ?? $packages->first();

        // Fetch terms FROM THE PACKAGE instead of global
        $paymentTerms = $defaultPackage ? $defaultPackage->paymentOptions()->orderBy('name')->get() : collect();
        $deliveryTerms = $defaultPackage ? $defaultPackage->deliveryOptions()->orderBy('name')->get() : collect();
        $shippingMethods = $defaultPackage ? $defaultPackage->shippingMethodOptions()->orderBy('name')->get() : collect();

        return new TermsPackagesInitialDataDTO(
            packages: $packages,
            paymentTerms: $paymentTerms,
            deliveryTerms: $deliveryTerms,
            shippingMethods: $shippingMethods,
        );
    }
}
