<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Src\Application\Maps\Services\GeocodingService;
use Src\Domain\Customers\Entities\Customer;
use Src\Domain\Customers\Entities\CustomerAddress;
use Src\Domain\Customers\Entities\Industry;
use Src\Domain\Customers\Enums\AddressType;
use Src\Domain\Customers\Enums\CustomerStatus;
use Src\Domain\Maps\Entities\CustomerMapData;

class ImportPolishCustomers extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:import-polish-customers';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Import Polish customers from Excel and geocode them synchronously';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $filePath = base_path('customer-data/polish-customers-1.xlsx');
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
        $workspaceId = 13; // Polen
        $countryId = 13;   // Polen

        // Industry Mapping
        $industryMap = [
            'Architekt' => 1,           // Architekten
            'Architekt wnętrz' => 1,    // Architekten
            'Biuro inżynierskie' => 2,  // Ingenieurbüros
            'Inżynier budownictwa' => 2, // Ingenieurbüros
            'Konstrukcje stalowe' => 3, // Metallbau
            'Balustrady' => 3,          // Metallbau
            'Stolarka okienna' => 4,    // Glasbau
            'Fasady' => 5,              // Fassadenbau
            'Konstrukcje aluminiowe' => 5, // Fassadenbau
            'Deweloper' => 6,           // Generalunternehmer
            'Generalny wykonawca' => 6, // Generalunternehmer
            'Firma budowlana' => 6,     // Generalunternehmer
        ];

        // Ensure "Facility Management" exists and map it to Generalunternehmer (ID 6) as requested,
        // OR as a new industry if that was the final decision.
        // User said: "you can add facility to like general unternehmeer as well"
        // So I will map it to ID 6.
        $industryMap['Facility management'] = 6;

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

                // --- 1. Map Columns ---
                $category = trim((string) ($rowData[0] ?? ''));    // A
                $businessName = trim((string) ($rowData[1] ?? '')); // B
                $street = trim((string) ($rowData[2] ?? ''));       // C
                $postalCode = trim((string) ($rowData[3] ?? ''));   // D
                $city = trim((string) ($rowData[4] ?? ''));         // E
                $stateRegion = trim((string) ($rowData[5] ?? ''));  // F (Voivodeship -> State)
                $countryStr = trim((string) ($rowData[6] ?? ''));   // G
                $phone = trim((string) ($rowData[7] ?? ''));        // H

                // Find first available email from columns K (10) to O (14)
                $email = null;
                for ($i = 10; $i <= 14; $i++) {
                    $val = trim((string) ($rowData[$i] ?? ''));
                    if (! empty($val)) {
                        $email = $val;
                        break;
                    }
                }

                // --- 2. Strict Filter ---
                // Must have all basic details
                if (empty($category) || empty($businessName) || empty($street) || empty($postalCode) ||
                    empty($city) || empty($stateRegion) || empty($countryStr)) {
                    $stats['skipped_filter']++;

                    continue; // Skip
                }

                // Must have at least one contact method
                if (empty($phone) && empty($email)) {
                    $stats['skipped_filter']++;

                    continue; // Skip
                }

                // --- 3. Duplicate Check ---
                // Check by Email OR (Company + City) in the same workspace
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
                    // We need to join addresses to check city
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
                    // $this->warn("Skipping duplicate: $businessName"); // Too noisy for progress bar
                    $stats['skipped_duplicate']++;

                    continue;
                }

                // --- 4. Import Transaction ---
                DB::transaction(function () use ($workspaceId, $countryId, $category, $businessName, $street, $postalCode, $city, $stateRegion, $phone, $email, $industryMap, $geocodingService, &$stats) {

                    // Determine Industry
                    $industryId = $industryMap[$category] ?? null;
                    // If not in map, it results in null (or we could default to something, but plan implies mapping specific ones)

                    // Create Customer
                    $customer = Customer::create([
                        'workspace_id' => $workspaceId,
                        'customer_type_id' => 1, // Default to 'Firmenkunde' (Business) or similar if acceptable default exists.
                        // Assuming null or default handled by DB/Model if not specified.
                        // But usually CustomerType is required.
                        // For now, leaving nullable/default as per migration or setting to 1 if standard.
                        'industry_id' => $industryId,
                        'country_id' => $countryId, // Customer Profile Country
                        'email' => $email,
                        'company' => $businessName,
                        'name' => $businessName, // Plan didn't specify Person Name, usinc Company as Name fallback or just leaving Name empty?
                        // "Either Company Name or Person Name is required." validation exists.
                        // Let's use Company for both if no Person Name column mapped.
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
                        'state' => $stateRegion, // Mapped from Col F
                        'country_id' => $countryId, // Address Country
                        'is_default' => true,
                    ]);

                    // --- 5. Geocoding ---
                    // Using 'PL' explicitly for country code hint, or we could pass "Poland"
                    $geoResult = $geocodingService->geocodeAddress($street, $city, $postalCode, 'PL');

                    if ($geoResult) {
                        CustomerMapData::create([
                            'customer_id' => $customer->id,
                            'latitude' => $geoResult->coordinates->latitude,
                            'longitude' => $geoResult->coordinates->longitude,
                            'location_type' => $geoResult->locationType,
                            'viewport' => $geoResult->viewport,
                            'partial_match' => $geoResult->partialMatch,
                        ]);

                        // Update address with refined data from Google
                        $address->update([
                            'place_id' => $geoResult->placeId,
                            'formatted_address' => $geoResult->formattedAddress,
                            // We can optionally overwrite state if Google gives a better one,
                            // but user specifically requested Col F -> State. So we might Keep Col F.
                            // The plan said: "Maps to customer_addresses.state".
                            // If we overwrite it with Google result, we lose Col F.
                            // Only update if Col F was empty (but we filtered empty).
                            // Let's ONLY update place_id and formatted_address.
                        ]);
                    }

                    $stats['imported']++;
                });

            } catch (\Exception $e) {
                // $this->error("Error on row $rowNum: " . $e->getMessage());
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
