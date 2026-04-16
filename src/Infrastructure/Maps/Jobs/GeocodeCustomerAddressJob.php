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
use Src\Domain\Customers\Entities\Customer;

class GeocodeCustomerAddressJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public int $backoff = 2; // 2 seconds between retries (rate limiting)

    public function __construct(
        public int $customerId,
        public bool $force = false
    ) {}

    public function handle(GeocodingService $geocodingService): void
    {
        /** @var Customer|null $customer */
        $customer = Customer::with('mapData')->find($this->customerId);

        if (! $customer) {
            Log::warning("Customer {$this->customerId} not found for geocoding");

            return;
        }

        // Skip if already has coordinates in MapData (unless forced, e.g. address edit)
        if (! $this->force && $customer->mapData && $customer->mapData->latitude && $customer->mapData->longitude) {
            return; // Already geocoded
        }

        // Geocode address
        $address = $customer->addresses()->where('is_default', true)->first();

        if (! $address) {
            Log::warning("No address found for customer {$customer->id}");

            return;
        }

        // Check if address has all required fields for geocoding
        if (! $address->street || ! $address->city || ! $address->postal_code) {
            Log::warning("Incomplete address for customer {$customer->id}, skipping geocode");

            return;
        }

        // Load address relationship to access country
        $address->load('country');

        $coordinates = $geocodingService->geocodeAddress(
            $address->street,
            $address->city,
            $address->postal_code,
            $address->country?->code  // ✅ FIXED: Use address country, not customer country
        );

        if ($coordinates && $coordinates->coordinates) {
            // Update or create CustomerMapData
            $customer->mapData()->updateOrCreate(
                ['customer_id' => $customer->id],
                [
                    'latitude' => $coordinates->coordinates->latitude,
                    'longitude' => $coordinates->coordinates->longitude,
                    'location_type' => $coordinates->locationType,
                    'viewport' => $coordinates->viewport,
                    'partial_match' => $coordinates->partialMatch,
                ]
            );

            // Save State
            if ($coordinates->state && $address->state !== $coordinates->state) {
                $address->update(['state' => $coordinates->state]);
            }

            // Save Detailed Geo Data
            if ($coordinates->placeId || $coordinates->formattedAddress) {
                $address->update([
                    'place_id' => $coordinates->placeId,
                    'formatted_address' => $coordinates->formattedAddress,
                ]);
            }

            // Update address country from Google's geocoded result
            // This fixes cases where the address was imported with the wrong country
            if ($coordinates->countryCode) {
                $geocodedCountry = \Illuminate\Support\Facades\DB::table('countries')
                    ->where('code', strtoupper($coordinates->countryCode))
                    ->first();

                if ($geocodedCountry && $address->country_id !== $geocodedCountry->id) {
                    $address->update(['country_id' => $geocodedCountry->id]);
                    $customer->update(['country_id' => $geocodedCountry->id]);
                    Log::info("Updated address/customer country for customer {$customer->id} from geocoded: {$coordinates->countryCode}");
                }
            }

            // Reassign workspace based on geocoded country
            if ($coordinates->countryCode) {
                app(WorkspaceReassignmentService::class)->reassignCustomer($customer, $coordinates->countryCode);
            }

            Log::info("Geocoded customer {$customer->id}: {$address->city} ({$address->country?->code})");
        } else {
            Log::warning("Failed to geocode customer {$customer->id}: {$address->city}");
        }

    }
}
