<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class MigratePolishCustomersCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:migrate-polish-customers';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Migrate Polish customers from German workspace and geocode them';

    public function handle()
    {
        $germanWorkspaceId = 1;
        $polishWorkspaceId = 13;
        $polandId = 13;

        $geocodingService = app(\Src\Application\Maps\Services\GeocodingService::class);

        $customers = \Src\Domain\Customers\Entities\Customer::withoutGlobalScopes()
            ->where('workspace_id', $germanWorkspaceId)
            ->where(function ($query) use ($polandId) {
                $query->where('country_id', $polandId)
                    ->orWhereHas('addresses', function ($q) use ($polandId) {
                        $q->where('country_id', $polandId);
                    });
            })
            ->with('addresses')
            ->get();

        $this->info('Found '.$customers->count().' customers to migrate.');

        foreach ($customers as $customer) {
            $this->info('Migrating: '.$customer->company);

            \Illuminate\Support\Facades\DB::transaction(function () use ($customer, $polishWorkspaceId, $polandId, $geocodingService) {
                // 1. Move to Polish Workspace & Update Country
                $customer->update([
                    'workspace_id' => $polishWorkspaceId,
                    'country_id' => $polandId,
                ]);

                // 2. Update Addresses to Poland & Geocode
                foreach ($customer->addresses as $address) {
                    $address->update(['country_id' => $polandId]);

                    // Geocode
                    if ($address->street && $address->city) {
                        $geoResult = $geocodingService->geocodeAddress(
                            $address->street,
                            $address->city,
                            $address->postal_code,
                            'PL'
                        );

                        if ($geoResult) {
                            \Src\Domain\Maps\Entities\CustomerMapData::updateOrCreate(
                                ['customer_id' => $customer->id],
                                [
                                    'latitude' => $geoResult->coordinates->latitude,
                                    'longitude' => $geoResult->coordinates->longitude,
                                    'location_type' => $geoResult->locationType,
                                    'viewport' => $geoResult->viewport,
                                    'partial_match' => $geoResult->partialMatch,
                                ]
                            );

                            $address->update([
                                'place_id' => $geoResult->placeId,
                                'formatted_address' => $geoResult->formattedAddress,
                                'state' => $geoResult->state,
                            ]);
                        }
                    }
                }
            });
        }

        $this->info('Customer migration completed.');

        // --- Migrate Leads ---
        $this->info('Searching for Leads to migrate...');

        $leads = \Src\Domain\Leads\Entities\Lead::withoutGlobalScopes()
            ->where('workspace_id', $germanWorkspaceId)
            ->where(function ($query) {
                $query->whereHas('company', function ($q) {
                    $q->where('formatted_address', 'like', '%Poland%')
                        ->orWhere('formatted_address', 'like', '%Polen%')
                        ->orWhere('formatted_address', 'like', '%, PL%')
                        ->orWhere('country', 'Poland')
                        ->orWhere('country', 'Polen')
                        ->orWhereIn('city', [
                            'Warszawa', 'Krakow', 'Kraków', 'Wroclaw', 'Wrocław',
                            'Poznan', 'Poznań', 'Gdansk', 'Gdańsk', 'Lodz', 'Łódź',
                            'Szczecin', 'Lublin', 'Katowice', 'Bydgoszcz',
                            'Bialystok', 'Białystok', 'Gdynia', 'Czestochowa',
                            'Częstochowa', 'Radom', 'Sosnowiec', 'Torun', 'Toruń',
                            'Gorzów Wielkopolski', 'Olsztyn', 'Bytów', 'Kęty', 'Gliwice',
                        ]);
                })
                    ->orWhereHas('mapData', function ($q) {
                        $q->where('longitude', '>', 15.0)
                            ->where('latitude', '>', 49.0)
                            ->where('latitude', '<', 55.0);
                    });
            })
            ->with(['company', 'mapData'])
            ->get();

        $this->info('Found '.$leads->count().' leads to migrate.');

        foreach ($leads as $lead) {
            $companyName = $lead->company ? $lead->company->name : 'Unknown Company';
            $this->info('Migrating Lead: '.$companyName);

            \Illuminate\Support\Facades\DB::transaction(function () use ($lead, $polishWorkspaceId, $geocodingService) {
                // 1. Move to Polish Workspace
                $lead->update(['workspace_id' => $polishWorkspaceId]);

                // 2. Update Company Country & Geocode
                if ($lead->company) {
                    $lead->company->update([
                        'country' => 'Poland',
                        'country_code' => 'PL',
                    ]);

                    // Geocode if address exists
                    if ($lead->company->street && $lead->company->city) {
                        $geoResult = $geocodingService->geocodeAddress(
                            $lead->company->street,
                            $lead->company->city,
                            $lead->company->zip,
                            'PL'
                        );

                        if ($geoResult) {
                            \Src\Domain\Leads\Entities\LeadMapData::updateOrCreate(
                                ['lead_id' => $lead->id],
                                [
                                    'latitude' => $geoResult->coordinates->latitude,
                                    'longitude' => $geoResult->coordinates->longitude,
                                    'location_type' => $geoResult->locationType,
                                    'viewport' => $geoResult->viewport,
                                    'partial_match' => $geoResult->partialMatch,
                                ]
                            );

                            $lead->company->update([
                                'place_id' => $geoResult->placeId,
                                'formatted_address' => $geoResult->formattedAddress,
                                'state' => $geoResult->state,
                            ]);
                        }
                    }
                }
            });
        }

        return 0;
    }
}
