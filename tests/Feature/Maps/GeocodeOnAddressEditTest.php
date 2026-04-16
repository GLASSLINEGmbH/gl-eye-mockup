<?php

declare(strict_types=1);

namespace Tests\Feature\Maps;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Src\Application\Customers\Commands\UpdateCustomer\UpdateCustomerCommand;
use Src\Application\Customers\Commands\UpdateCustomer\UpdateCustomerHandler;
use Src\Application\Maps\Services\GeocodingService;
use Src\Domain\Country\Entities\Country;
use Src\Domain\Customers\Entities\Customer;
use Src\Domain\Customers\Entities\CustomerAddress;
use Src\Domain\Maps\Entities\CustomerMapData;
use Src\Domain\Workspace\Entities\Workspace;
use Src\Infrastructure\Maps\Jobs\GeocodeCustomerAddressJob;
use Tests\TestCase;

class GeocodeOnAddressEditTest extends TestCase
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
    // Job-level: force flag tests
    // ───────────────────────────────────────

    #[Test]
    public function geocode_job_skips_when_coordinates_exist_and_not_forced(): void
    {
        Http::fake();

        $customer = Customer::factory()->create([
            'workspace_id' => $this->workspaceDe->id,
            'country_id' => $this->germany->id,
        ]);

        CustomerAddress::factory()->create([
            'customer_id' => $customer->id,
            'is_default' => true,
            'street' => 'Neue Straße 1',
            'city' => 'Berlin',
            'postal_code' => '10115',
        ]);

        // Pre-existing map data
        $customer->mapData()->create([
            'customer_id' => $customer->id,
            'latitude' => 48.0,
            'longitude' => 11.0,
        ]);

        // Without force => should skip
        $job = new GeocodeCustomerAddressJob($customer->id, force: false);
        $job->handle(new GeocodingService);

        Http::assertNothingSent();
    }

    #[Test]
    public function geocode_job_re_geocodes_when_forced_even_with_existing_coordinates(): void
    {
        Http::fake([
            'maps.googleapis.com/*' => Http::response(
                $this->fakeGeocodingResponse(52.52, 13.405, 'DE', 'Germany', 'Neue Straße 1, 10115 Berlin, Germany'),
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
            'is_default' => true,
            'street' => 'Neue Straße 1',
            'city' => 'Berlin',
            'postal_code' => '10115',
        ]);

        // Pre-existing OLD map data (München coordinates)
        $customer->mapData()->create([
            'customer_id' => $customer->id,
            'latitude' => 48.0,
            'longitude' => 11.0,
        ]);

        // With force: true => should re-geocode
        $job = new GeocodeCustomerAddressJob($customer->id, force: true);
        $job->handle(new GeocodingService);

        // Verify HTTP was called
        Http::assertSent(fn ($request) => str_contains($request->url(), 'maps.googleapis.com'));

        // Verify coordinates were UPDATED to the new values
        $mapData = CustomerMapData::where('customer_id', $customer->id)->first();
        $this->assertNotNull($mapData);
        $this->assertEquals(52.52, $mapData->latitude);
        $this->assertEquals(13.405, $mapData->longitude);
    }

    // ───────────────────────────────────────
    // UpdateCustomerHandler integration
    // ───────────────────────────────────────

    #[Test]
    public function update_handler_dispatches_geocode_job_with_force_when_address_changes(): void
    {
        Queue::fake();

        $customer = Customer::factory()->create([
            'workspace_id' => $this->workspaceDe->id,
            'country_id' => $this->germany->id,
        ]);

        CustomerAddress::factory()->create([
            'customer_id' => $customer->id,
            'is_default' => true,
            'street' => 'Alte Straße 5',
            'city' => 'München',
            'postal_code' => '80331',
        ]);

        // Pre-existing map data
        $customer->mapData()->create([
            'customer_id' => $customer->id,
            'latitude' => 48.0,
            'longitude' => 11.0,
        ]);

        $handler = app(UpdateCustomerHandler::class);
        $handler->handle(new UpdateCustomerCommand(
            customerId: $customer->id,
            street: 'Neue Straße 1',
            city: 'Berlin',
            postalCode: '10115',
        ));

        // Verify job was dispatched with force: true
        Queue::assertPushed(GeocodeCustomerAddressJob::class, function ($job) use ($customer) {
            return $job->customerId === $customer->id && $job->force === true;
        });
    }

    #[Test]
    public function update_handler_does_not_dispatch_geocode_when_no_address_changes(): void
    {
        Queue::fake();

        $customer = Customer::factory()->create([
            'workspace_id' => $this->workspaceDe->id,
            'country_id' => $this->germany->id,
        ]);

        $handler = app(UpdateCustomerHandler::class);
        $handler->handle(new UpdateCustomerCommand(
            customerId: $customer->id,
            email: 'new@example.com',
        ));

        // No geocode job should be dispatched when only email changes
        Queue::assertNotPushed(GeocodeCustomerAddressJob::class);
    }
}
