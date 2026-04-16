<?php

declare(strict_types=1);

namespace Src\Application\Maps\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Src\Domain\Maps\Data\GeocodingResult;
use Src\Domain\Maps\ValueObjects\MapCoordinates;

final readonly class GeocodingService
{
    private const TIMEOUT_SECONDS = 5;

    public function geocodeAddress(
        ?string $street,
        ?string $city,
        ?string $postalCode,
        ?string $countryCode
    ): ?GeocodingResult {
        $apiKey = config('services.google_maps.key');

        if (empty($apiKey)) {
            Log::error('Google Maps API key is missing.');

            return null;
        }

        // Construct the address string
        // Google Maps works best with a single string: "Street, Zip City, Country"
        $addressParts = array_filter([
            $street,
            trim(($postalCode ?? '').' '.($city ?? '')),
            $countryCode,
        ]);

        $addressString = implode(', ', $addressParts);

        if (empty($addressString)) {
            return null;
        }

        $url = 'https://maps.googleapis.com/maps/api/geocode/json';

        try {
            $params = [
                'address' => $addressString,
                'key' => $apiKey,
            ];

            // Use region bias to improve accuracy for the expected country
            if ($countryCode) {
                $params['region'] = strtolower($countryCode);
            }

            $response = Http::timeout(self::TIMEOUT_SECONDS)
                ->get($url, $params);

            if (! $response->successful()) {
                Log::warning('Google Maps Geocoding API failed', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);

                return null;
            }

            $data = $response->json();

            if (($data['status'] ?? 'UNKNOWN') !== 'OK') {
                Log::warning('Google Maps Geocoding returned non-OK status', [
                    'status' => $data['status'] ?? 'UNKNOWN',
                    'error_message' => $data['error_message'] ?? '',
                    'address' => $addressString,
                ]);

                return null;
            }

            $result = $data['results'][0] ?? null;

            if (isset($result['geometry']['location']['lat'], $result['geometry']['location']['lng'])) {
                $lat = (float) $result['geometry']['location']['lat'];
                $lng = (float) $result['geometry']['location']['lng'];

                Log::info('Geocoded successfully (Google)', [
                    'address' => $addressString,
                    'lat' => $lat,
                    'lng' => $lng,
                ]);

                $state = null;
                $fetchedCountryCode = null;

                if (isset($result['address_components'])) {
                    foreach ($result['address_components'] as $component) {
                        $types = $component['types'] ?? [];
                        if (in_array('administrative_area_level_1', $types)) {
                            $state = $component['long_name'];
                        }
                        if (in_array('country', $types)) {
                            $fetchedCountryCode = $component['short_name'];
                        }
                    }
                }

                return new GeocodingResult(
                    coordinates: new MapCoordinates(
                        latitude: $lat,
                        longitude: $lng
                    ),
                    viewport: $result['geometry']['viewport'] ?? null,
                    locationType: $result['geometry']['location_type'] ?? null,
                    partialMatch: $result['partial_match'] ?? false,
                    state: $state,
                    placeId: $result['place_id'] ?? null,
                    countryCode: $fetchedCountryCode,
                    formattedAddress: $result['formatted_address'] ?? null
                );
            }

        } catch (\Exception $e) {
            Log::warning('Google Maps Geocoding exception', [
                'error' => $e->getMessage(),
                'address' => $addressString,
            ]);

            return null;
        }

        return null;
    }
}
