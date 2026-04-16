<?php

declare(strict_types=1);

namespace Src\Presentation\CustomersManagement\Console\Commands;

use Illuminate\Console\Command;
use Src\Application\Maps\Services\GeocodingService;
use Src\Domain\Country\Entities\Country;
use Src\Domain\Customers\Entities\Customer;
use Src\Domain\Maps\Entities\CustomerMapData;

class GeocodeCustomersCommand extends Command
{
    protected $signature = 'customers:geocode
                            {--force : Re-geocode all customers, even those with existing coordinates}
                            {--only-missing : Only geocode customers without coordinates (default)}
                            {--limit= : Limit number of customers to geocode}
                            {--country= : Filter by country code (e.g., DE, AT, CH)}';

    protected $description = 'Geocode customer addresses to add latitude/longitude coordinates';

    public function __construct(
        private readonly GeocodingService $geocodingService
    ) {
        parent::__construct();
    }

    public function handle(): int
    {
        $this->info('Starting customer geocoding...');
        $this->newLine();

        // Build query
        $query = Customer::query()
            ->with(['country', 'addresses.country']); // Load address country

        // Filter options
        if ($this->option('force')) {
            $this->warn('⚠️  Force mode: Re-geocoding ALL customers');
        } else {
            // Default: only geocode customers without map data or missing coordinates
            $query->whereDoesntHave('mapData', function ($q) {
                $q->whereNotNull('latitude')->whereNotNull('longitude');
            });
        }

        if ($country = $this->option('country')) {
            $countryEntity = Country::where('code', strtoupper($country))->first();
            if (! $countryEntity) {
                $this->error("Country code '{$country}' not found.");

                return self::FAILURE;
            }

            // Filter by physical address country, not workspace country
            $query->whereHas('addresses', function ($q) use ($countryEntity) {
                $q->where('country_id', $countryEntity->id);
            });

            $this->info("Filtering by address country: {$country}");
        }

        if ($limit = $this->option('limit')) {
            $query->limit((int) $limit);
            $this->info("Limiting to {$limit} customers");
        }

        $customers = $query->get();

        if ($customers->isEmpty()) {
            $this->info('✅ No customers need geocoding.');

            return self::SUCCESS;
        }

        $this->info("Found {$customers->count()} customers to geocode");
        $this->newLine();

        // Progress bar
        $progressBar = $this->output->createProgressBar($customers->count());
        $progressBar->setFormat(' %current%/%max% [%bar%] %percent:3s%% - %message%');
        $progressBar->setMessage('Starting...');
        $progressBar->start();

        // Statistics
        $stats = [
            'successful' => 0,
            'failed' => 0,
            'skipped' => 0,
        ];

        foreach ($customers as $customer) {
            $progressBar->setMessage("Geocoding: {$customer->company}");

            try {
                // Get main address (default or first)
                $address = $customer->addresses->where('is_default', true)->first()
                    ?? $customer->addresses->first();

                // Skip if no address data
                if (! $address || (! $address->street && ! $address->city && ! $address->postal_code)) {
                    $stats['skipped']++;
                    $progressBar->advance();

                    continue;
                }

                $result = $this->geocodingService->geocodeAddress(
                    $address->street,
                    $address->city,
                    $address->postal_code,
                    $address->country->code ?? $customer->country->code ?? 'DE'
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

                    // Save State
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

                    // Save Country
                    if ($result->countryCode) {
                        $country = Country::where('code', $result->countryCode)->first();
                        if ($country && $address->country_id !== $country->id) {
                            $address->update(['country_id' => $country->id]);
                        }
                    }

                    $stats['successful']++;
                } else {
                    $stats['failed']++;
                }
            } catch (\Exception $e) {
                $stats['failed']++;
                $this->newLine();
                $this->error("Failed to geocode {$customer->company}: {$e->getMessage()}");
            }

            $progressBar->advance();
        }

        $progressBar->setMessage('Complete!');
        $progressBar->finish();
        $this->newLine(2);

        // Display statistics
        $this->info('📊 Geocoding Statistics:');
        $this->table(
            ['Metric', 'Count'],
            [
                ['Total Processed', $customers->count()],
                ['Successfully Geocoded', $stats['successful']],
                ['Failed', $stats['failed']],
                ['Skipped (No Address)', $stats['skipped']],
            ]
        );

        $this->newLine();
        $this->info('✅ Geocoding complete!');

        return self::SUCCESS;
    }
}
