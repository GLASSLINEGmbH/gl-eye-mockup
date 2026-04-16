<?php

declare(strict_types=1);

namespace Src\Application\Maps\QueryHandlers;

use Src\Application\Maps\Queries\GetMapFiltersQuery;
use Src\Domain\Customers\Entities\Customer;
use Src\Domain\Territories\Entities\Region;

final class GetMapFiltersHandler
{
    public function handle(GetMapFiltersQuery $query): array
    {
        $workspaceId = $query->workspaceId->value();
        $countries = [];
        $cities = [];

        // Fetch regions for Germany (assuming main territory for now)
        // or fetch regions assigned to the workspace country
        // TODO: Make this dynamic based on workspace country or config
        $regions = Region::query()
            ->where('country_id', 1) // Defaulting to Germany for territories
            ->orderBy('name')
            ->get(['id', 'name'])
            ->map(fn ($r) => ['id' => $r->id, 'name' => $r->name])
            ->toArray();

        $customerQuery = Customer::query()
            ->join('customer_map_data', 'customers.id', '=', 'customer_map_data.customer_id')
            ->select('customers.country_id')
            ->whereNotNull('customer_map_data.latitude')
            ->whereNotNull('customer_map_data.longitude')
            ->whereHas('country');

        if ($workspaceId) {
            $customerQuery->where('customers.workspace_id', $workspaceId);
        }

        $customers = $customerQuery->with(['country' => function ($q) {
            $q->select('id', 'name', 'code', 'translations');
        }])->distinct()->get();

        foreach ($customers as $customer) {
            if ($customer->country_id && $customer->country) {
                $key = $customer->country_id;
                if (! isset($countries[$key])) {
                    $countries[$key] = [
                        'id' => $customer->country_id,
                        'code' => $customer->country->code,
                        'name' => $customer->country->name_translated ?? $customer->country->code,
                    ];
                }
            }
        }

        sort($cities);

        return [
            'countries' => array_values($countries),
            'cities' => $cities,
            'regions' => $regions,
        ];
    }
}
