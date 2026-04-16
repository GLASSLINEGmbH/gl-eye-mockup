<?php

declare(strict_types=1);

namespace Src\Presentation\LeadsManagement\Console\Commands;

use Illuminate\Console\Command;
use Src\Application\Maps\Services\GeocodingService;
use Src\Domain\Leads\Entities\Lead;
use Src\Domain\Leads\Entities\LeadMapData;

class GeocodeAllLeadsCommand extends Command
{
    protected $signature = 'leads:geocode
                            {--force : Re-geocode all leads, even those with existing coordinates}
                            {--limit= : Limit number of leads to geocode}';

    protected $description = 'Geocode lead addresses to add latitude/longitude coordinates';

    public function __construct(
        private readonly GeocodingService $geocodingService
    ) {
        parent::__construct();
    }

    public function handle(): int
    {
        $this->info('Starting lead geocoding...');
        $this->newLine();

        $query = Lead::query()->with(['company']);

        if ($this->option('force')) {
            $this->warn('⚠️  Force mode: Re-geocoding ALL leads');
        } else {
            $query->whereDoesntHave('mapData', function ($q) {
                $q->whereNotNull('latitude')->whereNotNull('longitude');
            });
        }

        if ($limit = $this->option('limit')) {
            $query->limit((int) $limit);
            $this->info("Limiting to {$limit} leads");
        }

        $leads = $query->get();

        if ($leads->isEmpty()) {
            $this->info('✅ No leads need geocoding.');

            return self::SUCCESS;
        }

        $this->info("Found {$leads->count()} leads to geocode");
        $this->newLine();

        $progressBar = $this->output->createProgressBar($leads->count());
        $progressBar->start();

        $stats = ['successful' => 0, 'failed' => 0, 'skipped' => 0];

        foreach ($leads as $lead) {
            try {
                $company = $lead->company;

                if (! $company || (! $company->street && ! $company->city && ! $company->zip)) {
                    $stats['skipped']++;
                    $progressBar->advance();

                    continue;
                }

                $result = $this->geocodingService->geocodeAddress(
                    $company->street,
                    $company->city,
                    $company->zip,
                    $company->country_code
                );

                if ($result && $result->coordinates) {
                    LeadMapData::updateOrCreate(
                        ['lead_id' => $lead->id],
                        [
                            'latitude' => $result->coordinates->latitude,
                            'longitude' => $result->coordinates->longitude,
                            'location_type' => $result->locationType,
                            'viewport' => $result->viewport,
                            'partial_match' => $result->partialMatch,
                        ]
                    );

                    // Save State, Place ID, and Formatted Address to Company
                    if ($company) {
                        $updates = [];
                        if ($result->state) {
                            $updates['state'] = $result->state;
                        }
                        if ($result->placeId) {
                            $updates['place_id'] = $result->placeId;
                        }
                        if ($result->formattedAddress) {
                            $updates['formatted_address'] = $result->formattedAddress;
                        }

                        if (! empty($updates)) {
                            $company->update($updates);
                        }
                    }

                    // Sync legacy field
                    $plzData = $lead->plz_data ?? [];
                    if (is_string($plzData)) {
                        $plzData = json_decode($plzData, true) ?? [];
                    }
                    $plzData['lat'] = $result->coordinates->latitude;
                    $plzData['lng'] = $result->coordinates->longitude;
                    if ($result->state) {
                        $plzData['bundesland'] = $result->state;
                    }
                    $lead->plz_data = $plzData;
                    $lead->save();

                    $stats['successful']++;
                } else {
                    $stats['failed']++;
                }
            } catch (\Exception $e) {
                $stats['failed']++;
                // $this->error($e->getMessage()); // Silent fail to correct later/keep bar clean
            }
            $progressBar->advance();
        }

        $progressBar->finish();
        $this->newLine(2);

        $this->table(['Metric', 'Count'], [
            ['Total Processed', $leads->count()],
            ['Successful', $stats['successful']],
            ['Failed', $stats['failed']],
            ['Skipped', $stats['skipped']],
        ]);

        return self::SUCCESS;
    }
}
