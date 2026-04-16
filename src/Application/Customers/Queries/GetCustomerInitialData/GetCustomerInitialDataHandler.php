<?php

declare(strict_types=1);

namespace Src\Application\Customers\Queries\GetCustomerInitialData;

use Src\Application\Bus\QueryHandler;
use Src\Domain\Country\Entities\Country;
use Src\Domain\Customers\Entities\CustomerType;
use Src\Domain\Customers\Entities\DeliveryTermType;
use Src\Domain\Customers\Entities\Industry;
use Src\Domain\Customers\Entities\PaymentTermType;
use Src\Domain\Customers\Entities\ShippingMethodType;
use Src\Domain\TermsPackages\Entities\TermsPackage;

final readonly class GetCustomerInitialDataHandler implements QueryHandler
{
    public function handle(GetCustomerInitialDataQuery $query): array
    {
        return [
            'availableCustomerTypes' => CustomerType::where('active', true)->get(),
            'availableIndustries' => Industry::where('active', true)->get(),
            'availablePaymentTerms' => PaymentTermType::active()->ordered()->get(),
            'availableDeliveryTerms' => DeliveryTermType::active()->ordered()->get(),
            'availableShippingMethods' => ShippingMethodType::active()->ordered()->get(),
            'availableCountries' => Country::where('is_active', true)->orderBy('name')->get(['id', 'name']),
            'users' => \Src\Domain\Users\Entities\User::query()
                ->whereHas('roles', fn ($q) => $q->whereIn('name', ['Sales Representative', 'Sales Team Leader']))
                ->orderBy('name')
                ->get(['id', 'name', 'last_name'])
                ->map(fn ($u) => ['id' => $u->id, 'name' => trim($u->name.' '.$u->last_name)])
                ->toArray(),
            'termsPackages' => TermsPackage::where('workspace_id', $query->workspaceId)
                ->with([
                    'paymentTermType', 'deliveryTermType', 'shippingMethodType',
                    'paymentOptions', 'deliveryOptions', 'shippingMethodOptions',
                ])
                ->get(),
        ];
    }
}
