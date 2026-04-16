<?php

declare(strict_types=1);

namespace Src\Infrastructure\Customers\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Src\Application\Maps\Services\GeocodingService;
use Src\Application\Maps\Services\WorkspaceReassignmentService;
use Src\Domain\Country\Entities\Country;
use Src\Domain\Customers\Entities\Customer;
use Src\Domain\Maps\Entities\CustomerMapData;

class GeocodeCustomerJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public int $customerId
    ) {}

    public function handle(GeocodingService $geocodingService): void
    {
        $customer = Customer::with(['addresses', 'country'])->find($this->customerId);

        if (! $customer) {
            return;
        }

        // Get main address
        $address = $customer->addresses->where('is_default', true)->first()
            ?? $customer->addresses->first();

        if (! $address) {
            return;
        }

        $result = $geocodingService->geocodeAddress(
            $address->street,
            $address->city,
            $address->postal_code,
            $customer->country->code ?? 'DE'
        );

        if ($result && $result->coordinates) {
            CustomerMapData::updateOrCreate(
                ['customer_id' => $customer->id],
                [
                    'latitude' => $result->coordinates->latitude,
                    'longitude' => $result->coordinates->longitude,
                    'location_type' => $result->locationType,
                    'viewport' => $result->viewport,
                    'partial_match' => $result->partialMatch,
                ]
            );

            if ($result->state && $address->state !== $result->state) {
                $address->update(['state' => $result->state]);
            }

            // Save Detailed Geo Data
            if ($result->placeId || $result->formattedAddress) {
                $address->update([
                    'place_id' => $result->placeId,
                    'formatted_address' => $result->formattedAddress,
                ]);
            }

            if ($result->countryCode) {
                $country = Country::where('code', $result->countryCode)->first();
                if ($country && $address->country_id !== $country->id) {
                    $address->update(['country_id' => $country->id]);
                }

                // Reassign workspace based on geocoded country
                app(WorkspaceReassignmentService::class)->reassignCustomer($customer, $result->countryCode);
            }
        }
    }
}
