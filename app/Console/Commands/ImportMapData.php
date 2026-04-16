<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Src\Domain\Country\Entities\Country;
use Src\Domain\Customers\Entities\Customer;
use Src\Domain\Leads\Entities\Lead;

class ImportMapData extends Command
{
    protected $signature = 'maps:import-json {--path=c:/glassline/catalog_project/catalog/storage/app/public/map-data : Path to JSON files}';

    protected $description = 'Import map data (coordinates) from legacy JSON files into flattened columns';

    private array $countryMap = [];

    private array $idToCountryMap = [];

    public function handle(): int
    {
        $path = $this->option('path');

        if (! File::isDirectory($path)) {
            $this->error("Directory not found: {$path}");

            return 1;
        }

        if ($this->confirm('This will truncate all customers and leads data. Do you want to continue?', true)) {
            $this->info('Truncating tables...');

            \Illuminate\Support\Facades\Schema::disableForeignKeyConstraints();

            \Src\Domain\Maps\Entities\MapVisit::truncate();
            \Src\Domain\Customers\Entities\CustomerYearlyRevenue::truncate();
            \Src\Domain\Maps\Entities\CustomerMapData::truncate();
            \Src\Domain\Leads\Entities\LeadMapData::truncate();
            \Src\Domain\Customers\Entities\CustomerAddress::truncate();
            Customer::truncate();
            Lead::truncate();
            \Src\Domain\Leads\Entities\LeadCompany::truncate();

            \Illuminate\Support\Facades\Schema::enableForeignKeyConstraints();

            $this->info('Tables truncated.');
        }

        // Cache countries for fast lookup
        $this->countryMap = Country::all()->keyBy('name')->toArray();
        // Also map by ID if we assume some IDs match (risky, but can be a fallback)
        $this->idToCountryMap = Country::all()->keyBy('id')->toArray();

        $files = File::files($path);
        $jsonFiles = array_filter($files, fn ($file) => $file->getExtension() === 'json');

        $this->info('Found '.count($jsonFiles).' JSON files.');

        foreach ($jsonFiles as $file) {
            $filename = $file->getFilename();
            $this->info("Processing {$filename}...");

            // Extract workspace ID from filename (e.g. "workspace-1.json")
            $workspaceId = 1; // Default fallback
            if (preg_match('/workspace-(\d+)\.json/', $filename, $matches)) {
                $workspaceId = (int) $matches[1];
            } else {
                $this->warn('Could not determine workspace ID from filename, defaulting to 1.');
            }

            // Basic validation that workspace exists (optional, but good practice)
            // If it doesn't exist, we might want to skip or default to 1.
            // For now, we trust the file ID or fallback to 1.

            $data = json_decode(File::get($file->getRealPath()), true);

            if (! isset($data['customers']) && ! isset($data['leads'])) {
                $this->warn("Skipping {$filename}: No customers or leads keys found.");

                continue;
            }

            if (isset($data['customers'])) {
                $this->importPoints($data['customers'], 'customer', $workspaceId);
            }

            if (isset($data['leads'])) {
                $this->importPoints($data['leads'], 'lead', $workspaceId);
            }
        }

        $this->info('Import completed!');

        return 0;
    }

    private function importPoints(array $points, string $type, int $workspaceId): void
    {
        $bar = $this->output->createProgressBar(count($points));
        $bar->start();

        foreach ($points as $point) {
            // Ensure coordinates exist
            if (! isset($point['lat']) || ! isset($point['lng'])) {
                $bar->advance();

                continue;
            }

            if ($type === 'customer') {
                $this->updateOrCreateCustomer($point, $workspaceId);
            } else {
                $this->updateOrCreateLead($point, $workspaceId);
            }

            $bar->advance();
        }

        $bar->finish();
        $this->newLine();
    }

    private function updateOrCreateCustomer(array $data, int $workspaceId): void
    {
        // Since we truncate, we can just create
        // But to be safe and idempotent if run without truncate, check existence
        $customer = null;
        if (! empty($data['email'])) {
            $customer = Customer::where('email', $data['email'])->first();
        }

        if (! $customer && ! empty($data['company'])) {
            $customer = Customer::where('company', $data['company'])
                ->where('name', $data['name'])
                ->first();
        }

        $countryId = 1;
        if (isset($data['country_name']) && isset($this->countryMap[$data['country_name']])) {
            $countryId = $this->countryMap[$data['country_name']]['id'];
        } elseif (isset($data['country_id']) && isset($this->idToCountryMap[$data['country_id']])) {
            $countryId = $data['country_id'];
        }

        if (! $customer) {
            $customer = Customer::create([
                'workspace_id' => $workspaceId,
                'email' => $data['email'] ?? 'imported_'.uniqid().'@example.com',
                'name' => $data['name'] ?? 'Imported',
                'company' => $data['company'] ?? null,
                'phone' => $data['phone'] ?? null,
                'country_id' => $countryId,
                'status' => \Src\Domain\Customers\Enums\CustomerStatus::Active,
                'total_orders' => $data['total_orders'] ?? 0,
                'total_value' => $data['total_value'] ?? 0.00,
            ]);
        } else {
            // Update existing with potential new data
            $customer->update([
                'phone' => $data['phone'] ?? $customer->phone,
                'total_orders' => $data['total_orders'] ?? $customer->total_orders,
                'total_value' => $data['total_value'] ?? $customer->total_value,
            ]);
        }

        // Update or create map data
        $customer->mapData()->updateOrCreate(
            ['customer_id' => $customer->id],
            [
                'latitude' => $data['lat'],
                'longitude' => $data['lng'],
                'map_visited' => (bool) ($data['map_visited'] ?? false),
                'map_last_visited_at' => isset($data['map_last_visited_at']) ? $data['map_last_visited_at'] : null,
                'map_shape' => $data['map_shape'] ?? 'circle',
                'map_notes' => $data['map_notes'] ?? null,
                'cached_colors' => isset($data['colors']) ? $data['colors'] : null,
            ]
        );

        // Always ensure a default address exists
        $customer->addresses()->updateOrCreate(
            ['is_default' => true],
            [
                'street' => $data['street'] ?? null,
                'city' => $data['city'] ?? null,
                'postal_code' => $data['postal_code'] ?? null,
                'state' => $data['state'] ?? null,
                'country_id' => $countryId,
                'address_type' => \Src\Domain\Customers\Enums\AddressType::Billing,
            ]
        );

        // Import Revenue History
        $this->importRevenueHistory($customer->id, $data);
    }

    private function importRevenueHistory(int $customerId, array $data): void
    {
        // revenue_by_year: { "2024": 1500.00, "2023": 0.00 }
        $revenues = $data['revenue_by_year'] ?? [];
        // offer_volume_by_year: { "2024": 500.00 }
        $volumes = $data['offer_volume_by_year'] ?? [];

        // Collect all unique years
        $years = array_unique(array_merge(array_keys($revenues), array_keys($volumes)));

        foreach ($years as $year) {
            $yearInt = (int) $year;
            $rev = $revenues[$year] ?? 0;
            $vol = $volumes[$year] ?? null;

            \Src\Domain\Customers\Entities\CustomerYearlyRevenue::updateOrCreate(
                [
                    'customer_id' => $customerId,
                    'year' => $yearInt,
                ],
                [
                    'revenue' => (float) $rev,
                    'offer_volume' => $vol !== null ? (float) $vol : null,
                ]
            );
        }
    }

    private function updateOrCreateLead(array $data, int $workspaceId): void
    {
        $lead = null;
        if (! empty($data['email'])) {
            $lead = Lead::where('contact_email', $data['email'])->first();
        }

        if (! $lead) {
            // Create company if needed
            $company = \Src\Domain\Leads\Entities\LeadCompany::create([
                'name' => $data['company'] ?? 'Imported Company',
                'street' => $data['street'] ?? null,
                'city' => $data['city'] ?? null,
                'zip' => $data['postal_code'] ?? null,
                'state' => $data['state'] ?? null,
                'country' => $data['country_name'] ?? 'Germany',
                'country_code' => 'DE', // Placeholder
            ]);

            $lead = Lead::create([
                'workspace_id' => $workspaceId,
                'contact_email' => $data['email'] ?? 'imported_lead_'.uniqid().'@example.com',
                'contact_name' => $data['name'] ?? 'Imported Lead',
                'contact_phone' => $data['phone'] ?? null,
                'company_id' => $company->id,
                'status' => \Src\Domain\Leads\Enums\LeadStatus::NEW,
            ]);
        }

        // Update or create map data
        $lead->mapData()->updateOrCreate(
            ['lead_id' => $lead->id],
            [
                'latitude' => $data['lat'],
                'longitude' => $data['lng'],
                'visited' => (bool) ($data['map_visited'] ?? false),
                'last_visited_at' => isset($data['map_last_visited_at']) ? $data['map_last_visited_at'] : null,
                'shape' => $data['map_shape'] ?? 'circle',
                'notes' => $data['map_notes'] ?? null,
                'cached_colors' => isset($data['colors']) ? $data['colors'] : null,
            ]
        );

        if ($lead->company) {
            $lead->company->update([
                'street' => $data['street'] ?? $lead->company->street,
                'city' => $data['city'] ?? $lead->company->city,
                'zip' => $data['postal_code'] ?? $lead->company->zip,
            ]);
        }
    }
}
