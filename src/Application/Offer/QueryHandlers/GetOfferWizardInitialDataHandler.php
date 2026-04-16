<?php

declare(strict_types=1);

namespace Src\Application\Offer\QueryHandlers;

use Src\Application\Bus\Contracts\QueryBusContract;
use Src\Application\Bus\QueryHandler;
use Src\Application\Catalog\Services\CatalogBrowsingService;
use Src\Application\ContactPartners\Queries\ListContactPartners\ListContactPartnersQuery;
use Src\Application\Customers\Queries\ListCustomers\ListCustomersQuery;
use Src\Application\Offer\Data\OfferWizardInitialDataDTO;
use Src\Application\Offer\Queries\GetOfferDetailQuery;
use Src\Application\Offer\Queries\GetOfferWizardInitialDataQuery;
use Src\Domain\Catalog\Seeders\CustomProductsCatalogSeeder;
use Src\Domain\Offer\Enums\OfferSalesStage;
use Src\Domain\Shared\ValueObjects\WorkspaceId;
use Src\Presentation\CatalogManagement\Resources\CategoryResource;
use Src\Presentation\CatalogManagement\Resources\CollectionResource;
use Src\Presentation\CustomersManagement\Resources\CustomerResource;
use Src\Presentation\OfferManagement\Resources\OfferResource;

/**
 * Handler for GetOfferWizardInitialDataQuery.
 */
final readonly class GetOfferWizardInitialDataHandler implements QueryHandler
{
    public function __construct(
        private QueryBusContract $queryBus,
        private CatalogBrowsingService $catalogBrowsingService,
    ) {}

    public function handle(GetOfferWizardInitialDataQuery $query): OfferWizardInitialDataDTO
    {
        // Get existing offer if editing
        $existingOffer = null;
        if ($query->offerId) {
            $offerQuery = new GetOfferDetailQuery($query->offerId);
            $offer = $this->queryBus->ask($offerQuery);

            if ($offer) {
                // Auto-fix VAT rate if it's 0 or missing
                if ($offer->vat_rate === null || $offer->vat_rate == 0) {
                    $correctVatRate = $offer->workspace->country->vat_rate ?? 19.0;
                    $offer->vat_rate = $correctVatRate;
                    $offer->save();
                }

                $existingOffer = (new OfferResource($offer))->resolve();
            }
        }

        // Get workspace entity for default settings
        $workspace = \Src\Domain\Workspace\Entities\Workspace::with(['country.currency'])->find($query->workspaceId);

        // Fetch contact partners
        $contactPartnersQuery = new ListContactPartnersQuery(
            workspaceId: new WorkspaceId($query->workspaceId),
            perPage: 1000
        );
        $contactPartnersResult = $this->queryBus->ask($contactPartnersQuery);

        // Fetch customers (deferred in original, but we load here)
        $customersQuery = new ListCustomersQuery(workspaceId: $query->workspaceId);
        $customersResult = $this->queryBus->ask($customersQuery);

        // Extract customers from paginated result
        $customers = $customersResult['customers'] ?? [];

        // Get catalog data (excluding custom products category - it's for catalog display only)
        $generalCategories = $this->catalogBrowsingService->getGeneralCategories()
            ->reject(fn ($cat) => $cat->slug === CustomProductsCatalogSeeder::CUSTOM_PRODUCTS_GENERAL_CATEGORY_SLUG);
        $systems = $this->catalogBrowsingService->getSystems()
            ->reject(fn ($sys) => $sys->slug === CustomProductsCatalogSeeder::CUSTOM_PRODUCTS_SYSTEM_SLUG);

        // Get system categories if system_id is provided
        $systemCategories = [];
        $systemId = $query->systemId ?? $existingOffer['system_id'] ?? null;
        if ($systemId) {
            $result = $this->catalogBrowsingService->getSystemCategoriesWithVariants(
                (int) $systemId,
                $query->workspaceId
            );
            $categories = $result['categories'] ?? [];
            $systemCategories = CategoryResource::collection($categories)->resolve();
        }

        // Get reference data
        $customerTypes = \Src\Domain\Customers\Entities\CustomerType::where('active', true)->get()->toArray();
        $industries = \Src\Domain\Customers\Entities\Industry::where('active', true)->get()->toArray();
        $countries = \Src\Domain\Country\Entities\Country::all()->toArray();
        $paymentTerms = \Src\Domain\Customers\Entities\PaymentTermType::active()->ordered()->get()->toArray();
        $deliveryTerms = \Src\Domain\Customers\Entities\DeliveryTermType::active()->ordered()->get()->toArray();
        $shippingMethods = \Src\Domain\Customers\Entities\ShippingMethodType::active()->ordered()->get()->toArray();
        // Get terms packages
        $termsPackages = \Src\Domain\TermsPackages\Entities\TermsPackage::where('workspace_id', $query->workspaceId)
            ->with([
                'paymentTermType', 'deliveryTermType', 'shippingMethodType',
                'paymentOptions', 'deliveryOptions', 'shippingMethodOptions',
            ])
            ->get()
            ->toArray();

        return new OfferWizardInitialDataDTO(
            existingOffer: $existingOffer,
            contactPartners: $contactPartnersResult->contactPartners,
            customers: CustomerResource::collection($customers)->resolve(),
            generalCategories: CategoryResource::collection($generalCategories)->resolve(),
            systems: CollectionResource::collection($systems)->resolve(),
            customerTypes: $customerTypes,
            industries: $industries,
            countries: $countries,
            paymentTerms: $paymentTerms,
            deliveryTerms: $deliveryTerms,
            shippingMethods: $shippingMethods,
            termsPackages: $termsPackages,
            defaultSettings: [
                'currencyId' => $workspace->country->currency_id,
                'currencyCode' => $workspace->country->currency->code ?? 'EUR',
                'currencySymbol' => $workspace->country->currency->symbol ?? '€',
                'countryId' => $workspace->country->id,
                'countryName' => $workspace->country->name,
                'vatRate' => (float) $workspace->country->vat_rate,
            ],
            activeStep: $query->activeStep,
            systemCategories: $systemCategories,
            salesStageOptions: OfferSalesStage::options(),
        );
    }
}
