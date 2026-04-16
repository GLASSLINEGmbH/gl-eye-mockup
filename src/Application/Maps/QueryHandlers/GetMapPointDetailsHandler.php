<?php

declare(strict_types=1);

namespace Src\Application\Maps\QueryHandlers;

use Illuminate\Support\Facades\DB;
use Src\Application\Maps\Data\MapPointData;
use Src\Application\Maps\Queries\GetMapPointDetailsQuery;
use Src\Domain\Customers\Entities\Customer;
use Src\Domain\Leads\Entities\Lead;
use Src\Domain\Maps\Repositories\MapDataRepositoryInterface;
use Src\Domain\Maps\Services\ColorDeterminationService;

final readonly class GetMapPointDetailsHandler
{
    public function __construct(
        private MapDataRepositoryInterface $mapDataRepository,
        private ColorDeterminationService $colorService
    ) {}

    public function handle(GetMapPointDetailsQuery $query): MapPointData
    {
        if ($query->type === 'customer') {
            return $this->handleCustomer($query->id);
        }

        return $this->handleLead($query->id);
    }

    private function handleCustomer(int $id): MapPointData
    {
        $customer = Customer::with([
            'country:id,name,code,translations',
            'industry:id,name',
            'mapData',
            'addresses' => function ($q) {
                $q->orderByDesc('is_default');
            },
        ])->findOrFail($id);

        $mapData = $customer->mapData;

        // Use cached colors if available
        $cachedColors = $mapData?->cached_colors;
        if (is_string($cachedColors)) {
            $cachedColors = json_decode($cachedColors, true);
        }

        if (! empty($cachedColors) && is_array($cachedColors)) {
            $colors = $cachedColors;
        } else {
            $colors = $this->colorService->determineColors(
                $customer->total_orders ?? 0,
                [], // Placeholder
                false
            );
        }

        // Get Revenue History
        $revenues = \Src\Domain\Customers\Entities\CustomerYearlyRevenue::where('customer_id', $customer->id)->get();
        $revenueByYear = [];
        $offerVolumeByYear = [];

        foreach ($revenues as $revenue) {
            $revenueByYear[$revenue->year] = (float) $revenue->revenue;
            if ($revenue->offer_volume !== null) {
                $offerVolumeByYear[$revenue->year] = (float) $revenue->offer_volume;
            }
        }

        $defaultAddress = $customer->addresses->first();

        return new MapPointData(
            id: $customer->id,
            type: 'customer',
            name: $customer->name,
            company: $customer->company,
            email: $customer->email,
            phone: $customer->phone,
            website: $customer->website,
            street: $defaultAddress?->street,
            city: $defaultAddress?->city,
            postalCode: $defaultAddress?->postal_code,
            state: $defaultAddress?->state,
            countryId: $customer->country_id,
            countryName: $customer->country?->name_translated ?? $customer->country?->code,
            lat: $mapData?->latitude,
            lng: $mapData?->longitude,
            totalOrders: $customer->total_orders,
            totalValue: $customer->total_value ? (float) $customer->total_value : null,
            revenueByYear: $revenueByYear,
            offerVolumeByYear: $offerVolumeByYear,
            colors: $colors,
            isExistingCustomer: false,
            mapVisited: (bool) ($mapData?->map_visited ?? false),
            mapLastVisitedAt: $mapData?->map_last_visited_at?->toISOString(),
            mapShape: $mapData?->map_shape ?? 'circle',
            mapNotes: $mapData?->map_notes,
            industry: $customer->industry?->name,
            industryId: $customer->industry_id,
            boxGiven: (bool) ($mapData?->box_given ?? false),
            assignedUser: $this->resolveAssignedUserName('customer', $id),
        );
    }

    private function handleLead(int $id): MapPointData
    {
        $lead = Lead::with(['company', 'mapData'])->findOrFail($id);

        $colors = $this->colorService->determineLeadColor();

        $mapData = $lead->mapData;

        return new MapPointData(
            id: $lead->id,
            type: 'lead',
            name: $lead->contact_name,
            company: $lead->company?->name,
            email: $lead->contact_email ?: $lead->company?->email,
            phone: $lead->contact_phone ?: $lead->company?->phone,
            website: $lead->website ?: $lead->company?->website,
            street: $lead->company?->street,
            city: $lead->company?->city,
            postalCode: $lead->company?->zip,
            state: $lead->company?->state,
            countryId: null,
            countryName: $lead->company?->country_code,
            lat: $mapData?->latitude,
            lng: $mapData?->longitude,
            totalOrders: null,
            totalValue: null,
            revenueByYear: [],
            offerVolumeByYear: [],
            colors: $colors,
            isExistingCustomer: false,
            mapVisited: (bool) ($mapData?->visited ?? false),
            mapLastVisitedAt: $mapData?->last_visited_at?->toISOString(),
            mapShape: $mapData?->shape instanceof \UnitEnum ? $mapData->shape->value : (string) $mapData?->shape ?? 'circle',
            mapNotes: $mapData?->notes,
            industry: $lead->company?->sector,
            industryId: null,
            boxGiven: (bool) ($mapData?->box_given ?? false),
            assignedUser: $this->resolveAssignedUserName('lead', $id),
        );
    }

    private function resolveAssignedUserName(string $type, int $id): ?string
    {
        if ($type === 'customer') {
            $result = DB::table('customers')
                ->select([
                    DB::raw('COALESCE(assigned_users.name, territory_users.name) as assigned_user_name'),
                ])
                ->leftJoin('customer_assignments', 'customers.id', '=', 'customer_assignments.customer_id')
                ->leftJoin('users as assigned_users', 'customer_assignments.assigned_user_id', '=', 'assigned_users.id')
                ->leftJoin('customer_addresses as ca_default', function ($join) {
                    $join->on('customers.id', '=', 'ca_default.customer_id')
                        ->where('ca_default.is_default', true);
                })
                ->leftJoin('user_territories as cut', 'ca_default.region_id', '=', 'cut.region_id')
                ->leftJoin('users as territory_users', 'cut.user_id', '=', 'territory_users.id')
                ->where('customers.id', $id)
                ->first();
        } else {
            $result = DB::table('leads')
                ->select([
                    DB::raw('COALESCE(assigned_users.name, territory_users.name) as assigned_user_name'),
                ])
                ->leftJoin('users as assigned_users', 'leads.assigned_to_user_id', '=', 'assigned_users.id')
                ->join('lead_companies', 'leads.company_id', '=', 'lead_companies.id')
                ->leftJoin('user_territories as lut', 'lead_companies.region_id', '=', 'lut.region_id')
                ->leftJoin('users as territory_users', 'lut.user_id', '=', 'territory_users.id')
                ->where('leads.id', $id)
                ->first();
        }

        return $result?->assigned_user_name ?? null;
    }
}
