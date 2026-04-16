<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Src\Application\Maps\Services\GeocodingService;
use Src\Domain\Customers\Entities\Customer;
use Src\Domain\Customers\Entities\CustomerAddress;
use Src\Domain\Customers\Enums\AddressType;
use Src\Domain\Customers\Enums\CustomerStatus;
use Src\Domain\Maps\Entities\CustomerMapData;

class ImportSwissCustomers extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:import-swiss-customers';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Import Swiss customers from Excel and geocode them synchronously';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $filePath = base_path('customer-data/swiss-customers-1.xlsx');
        if (! file_exists($filePath)) {
            $this->error("File not found: $filePath");

            return 1;
        }

        $this->info('Loading Excel file...');

        try {
            $spreadsheet = IOFactory::load($filePath);
            $worksheet = $spreadsheet->getActiveSheet();
            $highestRow = $worksheet->getHighestRow();
            $highestColumn = $worksheet->getHighestColumn();
        } catch (\Exception $e) {
            $this->error('Error loading Excel file: '.$e->getMessage());

            return 1;
        }

        // Configuration constants
        $workspaceId = 15; // Switzerland
        $countryId = 16;   // Switzerland (CH)

        // Industry Mapping (Only Architekturbüro found so far)
        $industryMap = [
            'Architekturbüro' => 1, // Architekten
            // Future mappings can be added here
        ];

        // Service for Geocoding
        $geocodingService = app(GeocodingService::class);

        $stats = [
            'imported' => 0,
            'skipped_filter' => 0,
            'skipped_duplicate' => 0,
            'errors' => 0,
        ];

        $this->info('Starting import of '.($highestRow - 1).' rows...');

        $bar = $this->output->createProgressBar($highestRow - 1);
        $bar->start();

        for ($rowNum = 2; $rowNum <= $highestRow; $rowNum++) {
            $bar->advance();

            try {
                $rowData = $worksheet->rangeToArray('A'.$rowNum.':'.$highestColumn.$rowNum, null, true, false)[0];

                // Headers Mapping based on inspection:
                // A: Branche
                // B: Name
                // G: E-Mail
                // H: Telefon CH
                // I: Telefon Int
                // J: Straße
                // K: PLZ
                // L: Ort
                // N: Kanton

                $category = trim((string) ($rowData[0] ?? ''));     // A
                $businessName = trim((string) ($rowData[1] ?? '')); // B
                $email = trim((string) ($rowData[6] ?? ''));        // G
                /* Phone preference: International (Col I/8) then CH (Col H/7) */
                $phone = trim((string) ($rowData[8] ?? ''));        // I
                if (empty($phone)) {
                    $phone = trim((string) ($rowData[7] ?? ''));    // H
                }

                $street = trim((string) ($rowData[9] ?? ''));       // J
                $postalCode = trim((string) ($rowData[10] ?? ''));  // K
                $city = trim((string) ($rowData[11] ?? ''));        // L
                $state = trim((string) ($rowData[13] ?? ''));       // N (Kanton)

                // --- Street Quality Filter ---
                // Must have Category, Business Name, Street, PLZ, City, State
                if (empty($category) || empty($businessName) || empty($street) || empty($postalCode) ||
                    empty($city) || empty($state)) {
                    $stats['skipped_filter']++;

                    continue;
                }

                // Must have at least one contact method
                if (empty($phone) && empty($email)) {
                    $stats['skipped_filter']++;

                    continue;
                }

                // --- Duplicate Check ---
                $isDuplicate = false;
                if ($email) {
                    $emailExists = Customer::where('workspace_id', $workspaceId)
                        ->where('email', $email)
                        ->exists();
                    if ($emailExists) {
                        $isDuplicate = true;
                    }
                }

                if (! $isDuplicate) {
                    // Check Company + City
                    $companyCityExists = Customer::where('workspace_id', $workspaceId)
                        ->where('company', $businessName)
                        ->whereHas('addresses', function ($q) use ($city) {
                            $q->where('city', $city);
                        })
                        ->exists();
                    if ($companyCityExists) {
                        $isDuplicate = true;
                    }
                }

                if ($isDuplicate) {
                    $stats['skipped_duplicate']++;

                    continue;
                }

                // --- Import Transaction ---
                DB::transaction(function () use ($workspaceId, $countryId, $category, $businessName, $street, $postalCode, $city, $state, $phone, $email, $industryMap, $geocodingService, &$stats) {

                    $industryId = $industryMap[$category] ?? null;

                    // Create Customer
                    $customer = Customer::create([
                        'workspace_id' => $workspaceId,
                        'customer_type_id' => 1, // Default to Business
                        'industry_id' => $industryId,
                        'country_id' => $countryId,
                        'email' => $email,
                        'company' => $businessName,
                        'name' => $businessName,
                        'phone' => $phone,
                        'status' => CustomerStatus::Active,
                    ]);

                    // Create Address
                    $address = CustomerAddress::create([
                        'customer_id' => $customer->id,
                        'address_type' => AddressType::Billing,
                        'street' => $street,
                        'city' => $city,
                        'postal_code' => $postalCode,
                        'state' => $state,
                        'country_id' => $countryId,
                        'is_default' => true,
                    ]);

                    // --- Geocoding ---
                    $geoResult = $geocodingService->geocodeAddress($street, $city, $postalCode, 'CH');

                    if ($geoResult) {
                        CustomerMapData::create([
                            'customer_id' => $customer->id,
                            'latitude' => $geoResult->coordinates->latitude,
                            'longitude' => $geoResult->coordinates->longitude,
                            'location_type' => $geoResult->locationType,
                            'viewport' => $geoResult->viewport,
                            'partial_match' => $geoResult->partialMatch,
                        ]);

                        $address->update([
                            'place_id' => $geoResult->placeId,
                            'formatted_address' => $geoResult->formattedAddress,
                            // Ideally keep the excel state (Kanton) as it is usually clean in Swiss data
                        ]);
                    }

                    $stats['imported']++;
                });

            } catch (\Exception $e) {
                $stats['errors']++;
            }
        }

        $bar->finish();
        $this->newLine(2);

        $this->info('Import Completed.');
        $this->table(
            ['Metric', 'Count'],
            [
                ['Imported', $stats['imported']],
                ['Skipped (Quality Filter)', $stats['skipped_filter']],
                ['Skipped (Duplicate)', $stats['skipped_duplicate']],
                ['Errors', $stats['errors']],
            ]
        );

        return 0;
    }
}
