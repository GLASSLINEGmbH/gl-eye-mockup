<?php

declare(strict_types=1);

namespace Src\Infrastructure\Maps\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Src\Application\Maps\Services\GeocodingService;
use Src\Application\Maps\Services\WorkspaceReassignmentService;
use Src\Domain\Leads\Entities\Lead;

class GeocodeLeadAddressJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public int $backoff = 2;

    public function __construct(
        public int $leadId
    ) {}

    public function handle(GeocodingService $geocodingService): void
    {
        /** @var Lead|null $lead */
        $lead = Lead::with('mapData')->find($this->leadId);

        if (! $lead) {
            Log::warning("Lead {$this->leadId} not found for geocoding");

            return;
        }

        // Skip if already has coordinates in MapData
        if ($lead->mapData && $lead->mapData->latitude && $lead->mapData->longitude) {
            return; // Already geocoded
        }

        // Geocode address
        $company = $lead->company;

        if (! $company) {
            Log::warning("No company found for lead {$lead->id}");

            return;
        }

        $coordinates = $geocodingService->geocodeAddress(
            $company->street,
            $company->city,
            $company->zip,
            $company->country_code
        );

        if ($coordinates && $coordinates->coordinates) {
            // Update or create LeadMapData
            $lead->mapData()->updateOrCreate(
                ['lead_id' => $lead->id],
                [
                    'latitude' => $coordinates->coordinates->latitude,
                    'longitude' => $coordinates->coordinates->longitude,
                    'location_type' => $coordinates->locationType,
                    'viewport' => $coordinates->viewport,
                    'partial_match' => $coordinates->partialMatch,
                ]
            );

            // Update Company with extra geodata
            if ($company) {
                $updates = [];
                if ($coordinates->state) {
                    $updates['state'] = $coordinates->state;
                }
                if ($coordinates->placeId) {
                    $updates['place_id'] = $coordinates->placeId;
                }
                if ($coordinates->formattedAddress) {
                    $updates['formatted_address'] = $coordinates->formattedAddress;
                }
                // Update country_code from Google's geocoded result
                if ($coordinates->countryCode && strtoupper($coordinates->countryCode) !== strtoupper($company->country_code ?? '')) {
                    $updates['country_code'] = strtoupper($coordinates->countryCode);
                    Log::info("Updated lead company {$company->id} country_code from '{$company->country_code}' to '{$coordinates->countryCode}'");
                }

                if (! empty($updates)) {
                    $company->update($updates);
                }
            }

            // Also update legacy plz_data field
            $plzData = $lead->plz_data ?? [];
            if (is_string($plzData)) {
                $plzData = json_decode($plzData, true) ?? [];
            }
            $plzData['lat'] = $coordinates->coordinates->latitude;
            $plzData['lng'] = $coordinates->coordinates->longitude;
            if ($coordinates->state) {
                $plzData['bundesland'] = $coordinates->state;
            }
            $lead->plz_data = $plzData;
            $lead->save();

            // Reassign workspace based on geocoded country
            if ($coordinates->countryCode) {
                app(WorkspaceReassignmentService::class)->reassignLead($lead, $coordinates->countryCode);
            }

            Log::info("Geocoded lead {$lead->id}: {$company->city}");
        } else {
            Log::warning("Failed to geocode lead {$lead->id}: {$lead->company?->city}");
        }

    }
}
