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

class ImportRussianCustomers extends Command
{
    protected $signature = 'app:import-russian-customers';

    protected $description = 'Import Russian customers from russian-customers-3.xlsx with geocoding';

    public function handle()
    {
        $filePath = base_path('customer-data/russian-customers-3.xlsx');
        if (! file_exists($filePath)) {
            $this->error("File not found: $filePath");

            return 1;
        }

        $this->info('Loading Excel file...');

        try {
            $spreadsheet = IOFactory::load($filePath);
            $worksheet = $spreadsheet->getActiveSheet();
            $highestRow = $worksheet->getHighestRow();
        } catch (\Exception $e) {
            $this->error('Error loading Excel file: '.$e->getMessage());

            return 1;
        }

        // Constants
        $workspaceId = 14; // Russland
        $countryId = 14;   // Russland (RU)

        $geocodingService = app(GeocodingService::class);

        $stats = [
            'imported' => 0,
            'skipped_filter' => 0,
            'skipped_duplicate' => 0,
            'errors' => 0,
        ];

        // Data starts at row 3 (row 1-2 are headers)
        $this->info('Starting import of '.($highestRow - 2).' rows...');

        $bar = $this->output->createProgressBar($highestRow - 2);
        $bar->start();

        for ($rowNum = 3; $rowNum <= $highestRow; $rowNum++) {
            $bar->advance();

            try {
                // Column mapping:
                // C: Наименование (Company)
                // I: Адрес (Address)
                // J: Сайт (Website)
                // K: Email
                // L: Телефон (Phone)

                $company = trim((string) ($worksheet->getCell('C'.$rowNum)->getValue() ?? ''));
                $address = trim((string) ($worksheet->getCell('I'.$rowNum)->getValue() ?? ''));
                $website = trim((string) ($worksheet->getCell('J'.$rowNum)->getValue() ?? ''));
                $email = trim((string) ($worksheet->getCell('K'.$rowNum)->getValue() ?? ''));
                $phone = trim((string) ($worksheet->getCell('L'.$rowNum)->getValue() ?? ''));

                // Quality Filter: Must have Company + Address + (Email OR Phone)
                if (empty($company) || empty($address)) {
                    $stats['skipped_filter']++;

                    continue;
                }

                if (empty($email) && empty($phone)) {
                    $stats['skipped_filter']++;

                    continue;
                }

                // Duplicate Check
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
                    $companyExists = Customer::where('workspace_id', $workspaceId)
                        ->where('company', $company)
                        ->exists();
                    if ($companyExists) {
                        $isDuplicate = true;
                    }
                }

                if ($isDuplicate) {
                    $stats['skipped_duplicate']++;

                    continue;
                }

                // Import
                DB::transaction(function () use ($workspaceId, $countryId, $company, $address, $website, $email, $phone, $geocodingService, &$stats) {

                    $customer = Customer::create([
                        'workspace_id' => $workspaceId,
                        'customer_type_id' => 1,
                        'country_id' => $countryId,
                        'email' => $email,
                        'company' => $company,
                        'name' => $company,
                        'phone' => $phone,
                        'website' => $website,
                        'status' => CustomerStatus::Active,
                    ]);

                    // Create Address (use full address as street for geocoding)
                    $customerAddress = CustomerAddress::create([
                        'customer_id' => $customer->id,
                        'address_type' => AddressType::Billing,
                        'street' => $address,
                        'city' => '',
                        'postal_code' => '',
                        'state' => '',
                        'country_id' => $countryId,
                        'is_default' => true,
                    ]);

                    // Geocode using full address
                    $geoResult = $geocodingService->geocodeAddress($address, '', '', 'RU');

                    if ($geoResult) {
                        CustomerMapData::create([
                            'customer_id' => $customer->id,
                            'latitude' => $geoResult->coordinates->latitude,
                            'longitude' => $geoResult->coordinates->longitude,
                            'location_type' => $geoResult->locationType,
                            'viewport' => $geoResult->viewport,
                            'partial_match' => $geoResult->partialMatch,
                        ]);

                        $customerAddress->update([
                            'place_id' => $geoResult->placeId,
                            'formatted_address' => $geoResult->formattedAddress,
                            'state' => $geoResult->state,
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
