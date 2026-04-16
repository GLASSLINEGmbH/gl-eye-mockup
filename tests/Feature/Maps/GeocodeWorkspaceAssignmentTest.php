<?php

declare(strict_types=1);

namespace Tests\Feature\Maps;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use PHPUnit\Framework\Attributes\Test;
use Src\Application\Maps\Services\GeocodingService;
use Src\Domain\Country\Entities\Country;
use Src\Domain\Customers\Entities\Customer;
use Src\Domain\Customers\Entities\CustomerAddress;
use Src\Domain\Leads\Entities\Lead;
use Src\Domain\Leads\Entities\LeadCompany;
use Src\Domain\Workspace\Entities\Workspace;
use Src\Infrastructure\Maps\Jobs\GeocodeCustomerAddressJob;
use Src\Infrastructure\Maps\Jobs\GeocodeLeadAddressJob;
use Tests\TestCase;

class GeocodeWorkspaceAssignmentTest extends TestCase
{
    use RefreshDatabase;

    private Country $germany;

    private Country $austria;

    private Workspace $workspaceDe;

    private Workspace $workspaceAt;

    protected function setUp(): void
    {
        parent::setUp();

        $this->germany = Country::factory()->create(['id' => 1, 'code' => 'DE', 'name' => 'Deutschland']);
        $this->austria = Country::factory()->create(['id' => 2, 'code' => 'AT', 'name' => 'Österreich']);

        $this->workspaceDe = Workspace::factory()->create(['id' => 1, 'name' => 'Deutschland', 'country_id' => $this->germany->id]);
        $this->workspaceAt = Workspace::factory()->create(['id' => 2, 'name' => 'Österreich', 'country_id' => $this->austria->id]);

        config(['services.google_maps.key' => 'test-api-key']);
    }

    /**
     * Build a fake Google Geocoding API response.
     */
    private function fakeGeocodingResponse(
        float $lat,
        float $lng,
        string $countryCode,
        string $countryName,
        string $formattedAddress,
        ?string $state = null
    ): array {
        $addressComponents = [
            [
                'long_name' => $countryName,
                'short_name' => $countryCode,
                'types' => ['country', 'political'],
            ],
        ];

        if ($state) {
            $addressComponents[] = [
                'long_name' => $state,
                'short_name' => $state,
                'types' => ['administrative_area_level_1', 'political'],
            ];
        }

        return [
            'status' => 'OK',
            'results' => [
                [
                    'geometry' => [
                        'location' => ['lat' => $lat, 'lng' => $lng],
                        'viewport' => [
                            'northeast' => ['lat' => $lat + 0.01, 'lng' => $lng + 0.01],
                            'southwest' => ['lat' => $lat - 0.01, 'lng' => $lng - 0.01],
                        ],
                        'location_type' => 'ROOFTOP',
                    ],
                    'address_components' => $addressComponents,
                    'formatted_address' => $formattedAddress,
                    'place_id' => 'ChIJ_test_place_id',
                    'partial_match' => false,
                ],
            ],
        ];
    }

    // ───────────────────────────────────────
    // GeocodingService Tests
    // ───────────────────────────────────────

    #[Test]
    public function geocoding_service_does_not_duplicate_address_components(): void
    {
        Http::fake([
            'maps.googleapis.com/*' => Http::response(
                $this->fakeGeocodingResponse(47.28, 15.69, 'AT', 'Austria', 'Gewerbestraße 9, 8184 Anger, Austria', 'Steiermark'),
                200
            ),
        ]);

        $service = new GeocodingService;
        $result = $service->geocodeAddress('Gewerbestraße 9', 'Anger', '8184', 'AT');

        $this->assertNotNull($result);
        $this->assertEquals('AT', $result->countryCode);
        $this->assertEquals('Steiermark', $result->state);

        // Verify only ONE request was made and the address doesn't have duplicated city+zip
        Http::assertSent(function ($request) {
            $address = $request->data()['address'] ?? '';
            // Count occurrences of "8184 Anger" — should appear exactly once
            $occurrences = substr_count($address, '8184 Anger');

            return $occurrences === 1;
        });
    }

    #[Test]
    public function geocoding_service_sends_region_bias(): void
    {
        Http::fake([
            'maps.googleapis.com/*' => Http::response(
                $this->fakeGeocodingResponse(47.28, 15.69, 'AT', 'Austria', 'Gewerbestraße 9, 8184 Anger, Austria'),
                200
            ),
        ]);

        $service = new GeocodingService;
        $service->geocodeAddress('Gewerbestraße 9', 'Anger', '8184', 'AT');

        Http::assertSent(function ($request) {
            return ($request->data()['region'] ?? '') === 'at';
        });
    }

    #[Test]
    public function geocoding_service_omits_region_when_no_country_code(): void
    {
        Http::fake([
            'maps.googleapis.com/*' => Http::response(
                $this->fakeGeocodingResponse(48.13, 11.57, 'DE', 'Germany', 'Munich, Germany'),
                200
            ),
        ]);

        $service = new GeocodingService;
        $service->geocodeAddress('Hauptstraße 1', 'München', '80331', null);

        Http::assertSent(function ($request) {
            return ! isset($request->data()['region']) || $request->data()['region'] === '';
        });
    }

    // ───────────────────────────────────────
    // GeocodeCustomerAddressJob Tests
    // ───────────────────────────────────────

    #[Test]
    public function customer_geocoding_updates_country_id_from_google_result(): void
    {
        Http::fake([
            'maps.googleapis.com/*' => Http::response(
                $this->fakeGeocodingResponse(47.28, 15.69, 'AT', 'Austria', 'Gewerbestraße 9, 8184 Anger, Austria', 'Steiermark'),
                200
            ),
        ]);

        // Customer incorrectly assigned to Germany
        $customer = Customer::factory()->create([
            'workspace_id' => $this->workspaceDe->id,
            'country_id' => $this->germany->id,
            'company' => 'Tischlerei Zottler',
        ]);

        $address = CustomerAddress::factory()->create([
            'customer_id' => $customer->id,
            'country_id' => $this->germany->id, // Wrong!
            'street' => 'Gewerbestraße 9',
            'city' => 'Anger',
            'postal_code' => '8184',
            'is_default' => true,
        ]);

        // Run the geocoding job
        $job = new GeocodeCustomerAddressJob($customer->id);
        $job->handle(new GeocodingService);

        // Verify customer country was updated to Austria
        $customer->refresh();
        $this->assertEquals($this->austria->id, $customer->country_id);

        // Verify address country was updated
        $address->refresh();
        $this->assertEquals($this->austria->id, $address->country_id);

        // Verify workspace was reassigned to Austria
        $this->assertEquals($this->workspaceAt->id, $customer->workspace_id);

        // Verify map data was created
        $this->assertDatabaseHas('customer_map_data', [
            'customer_id' => $customer->id,
            'latitude' => 47.28,
            'longitude' => 15.69,
        ]);
    }

    #[Test]
    public function customer_geocoding_does_not_change_country_when_google_agrees(): void
    {
        Http::fake([
            'maps.googleapis.com/*' => Http::response(
                $this->fakeGeocodingResponse(48.13, 11.57, 'DE', 'Germany', 'Hauptstraße 1, 80331 München, Germany'),
                200
            ),
        ]);

        $customer = Customer::factory()->create([
            'workspace_id' => $this->workspaceDe->id,
            'country_id' => $this->germany->id,
        ]);

        CustomerAddress::factory()->create([
            'customer_id' => $customer->id,
            'country_id' => $this->germany->id,
            'street' => 'Hauptstraße 1',
            'city' => 'München',
            'postal_code' => '80331',
            'is_default' => true,
        ]);

        $job = new GeocodeCustomerAddressJob($customer->id);
        $job->handle(new GeocodingService);

        $customer->refresh();
        // Should remain in Germany
        $this->assertEquals($this->germany->id, $customer->country_id);
        $this->assertEquals($this->workspaceDe->id, $customer->workspace_id);
    }

    // ───────────────────────────────────────
    // GeocodeLeadAddressJob Tests
    // ───────────────────────────────────────

    #[Test]
    public function lead_geocoding_updates_company_country_code_from_google_result(): void
    {
        Http::fake([
            'maps.googleapis.com/*' => Http::response(
                $this->fakeGeocodingResponse(47.28, 15.69, 'AT', 'Austria', 'Gewerbestraße 9, 8184 Anger, Austria', 'Steiermark'),
                200
            ),
        ]);

        $company = LeadCompany::factory()->create([
            'street' => 'Gewerbestraße 9',
            'city' => 'Anger',
            'zip' => '8184',
            'country_code' => 'DE', // Wrong country code
        ]);

        $lead = Lead::factory()->create([
            'workspace_id' => $this->workspaceDe->id,
            'company_id' => $company->id,
        ]);

        $job = new GeocodeLeadAddressJob($lead->id);
        $job->handle(new GeocodingService);

        // Verify company country_code was corrected
        $company->refresh();
        $this->assertEquals('AT', $company->country_code);

        // Verify lead workspace was reassigned to Austria
        $lead->refresh();
        $this->assertEquals($this->workspaceAt->id, $lead->workspace_id);

        // Verify map data was created
        $this->assertDatabaseHas('lead_map_data', [
            'lead_id' => $lead->id,
            'latitude' => 47.28,
            'longitude' => 15.69,
        ]);
    }

    #[Test]
    public function lead_geocoding_does_not_change_country_when_google_agrees(): void
    {
        Http::fake([
            'maps.googleapis.com/*' => Http::response(
                $this->fakeGeocodingResponse(48.13, 11.57, 'DE', 'Germany', 'Hauptstraße 1, 80331 München, Germany'),
                200
            ),
        ]);

        $company = LeadCompany::factory()->create([
            'street' => 'Hauptstraße 1',
            'city' => 'München',
            'zip' => '80331',
            'country_code' => 'DE',
        ]);

        $lead = Lead::factory()->create([
            'workspace_id' => $this->workspaceDe->id,
            'company_id' => $company->id,
        ]);

        $job = new GeocodeLeadAddressJob($lead->id);
        $job->handle(new GeocodingService);

        $company->refresh();
        $this->assertEquals('DE', $company->country_code);

        $lead->refresh();
        $this->assertEquals($this->workspaceDe->id, $lead->workspace_id);
    }

    #[Test]
    public function lead_geocoding_skips_if_already_geocoded(): void
    {
        Http::fake();

        $lead = Lead::factory()->create([
            'workspace_id' => $this->workspaceDe->id,
        ]);

        // Pre-create map data with coordinates
        $lead->mapData()->create([
            'lead_id' => $lead->id,
            'latitude' => 48.0,
            'longitude' => 11.0,
        ]);

        $job = new GeocodeLeadAddressJob($lead->id);
        $job->handle(new GeocodingService);

        // No HTTP request should be made
        Http::assertNothingSent();
    }

    #[Test]
    public function customer_geocoding_skips_if_already_geocoded(): void
    {
        Http::fake();

        $customer = Customer::factory()->create([
            'workspace_id' => $this->workspaceDe->id,
            'country_id' => $this->germany->id,
        ]);

        CustomerAddress::factory()->create([
            'customer_id' => $customer->id,
            'is_default' => true,
        ]);

        // Pre-create map data with coordinates
        $customer->mapData()->create([
            'customer_id' => $customer->id,
            'latitude' => 48.0,
            'longitude' => 11.0,
        ]);

        $job = new GeocodeCustomerAddressJob($customer->id);
        $job->handle(new GeocodingService);

        Http::assertNothingSent();
    }
}
