<?php

namespace Src\Infrastructure\Customers\Services;

use PhpOffice\PhpSpreadsheet\Reader\Xlsx;
use Src\Application\Geo\Services\RegionAssignmentService;
use Src\Domain\Country\Entities\Country;
use Src\Domain\Customers\Entities\Customer;
use Src\Domain\Customers\Entities\CustomerAddress;
use Src\Domain\Customers\Entities\CustomerYearlyRevenue;
use Src\Domain\Customers\Entities\Industry;
use Src\Domain\Customers\Enums\AddressType;
use Src\Domain\Workspace\Entities\Workspace;

// use Src\Infrastructure\Customers\Jobs\GeocodeCustomerJob;

class CustomerImportService
{
    private array $stats = [
        'total_rows' => 0,
        'imported' => 0,
        'skipped' => 0,
        'errors' => 0,
    ];

    private array $industryMapping = [];

    private array $countryMapping = [];

    private array $workspaceMapping = [];

    private RegionAssignmentService $regionAssignmentService;

    public function __construct()
    {
        $this->loadMappings();
        $this->regionAssignmentService = new RegionAssignmentService;
    }

    private function loadMappings(): void
    {
        // Load industry code to ID mapping
        $industries = Industry::all();
        foreach ($industries as $industry) {
            $this->industryMapping[$industry->code] = $industry->id;
        }

        // Load country code to ID mapping
        $countries = Country::all();
        foreach ($countries as $country) {
            $this->countryMapping[$country->code] = $country->id;
        }

        // Load workspace mapping (country_id => workspace_id)
        $workspaces = Workspace::all();
        foreach ($workspaces as $workspace) {
            // Map country_id to workspace_id
            $this->workspaceMapping[$workspace->country_id] = $workspace->id;
        }
    }

    public function import(
        string $filePath,
        int $defaultWorkspaceId = 1,
        bool $dryRun = false,
        int $chunkSize = 1000,
        ?callable $progressCallback = null
    ): array {
        // Detect file type
        $extension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));

        if ($extension === 'csv') {
            return $this->importFromCsv($filePath, $defaultWorkspaceId, $dryRun, $progressCallback);
        } else {
            return $this->importFromExcel($filePath, $defaultWorkspaceId, $dryRun, $chunkSize, $progressCallback);
        }
    }

    private function importFromCsv(
        string $filePath,
        int $defaultWorkspaceId,
        bool $dryRun,
        ?callable $progressCallback
    ): array {
        // First, check the BOM to detect encoding
        $handle = fopen($filePath, 'rb');
        if (! $handle) {
            throw new \Exception("Unable to open CSV file: {$filePath}");
        }

        $bom = fread($handle, 3);
        $encoding = 'Windows-1252'; // Default fallback
        $skipBytes = 0;

        if (str_starts_with($bom, "\xFF\xFE")) {
            $encoding = 'UTF-16LE';
            $skipBytes = 2;
        } elseif (str_starts_with($bom, "\xFE\xFF")) {
            $encoding = 'UTF-16BE';
            $skipBytes = 2;
        } elseif (str_starts_with($bom, "\xEF\xBB\xBF")) {
            $encoding = 'UTF-8';
            $skipBytes = 3;
        }
        fclose($handle);

        // Re-open with the correct filter for transparent conversion
        $filterPath = "php://filter/read=convert.iconv.{$encoding}%2fUTF-8/resource=".$filePath;
        $handle = fopen($filterPath, 'r');

        if (! $handle) {
            throw new \Exception("Unable to open filtered CSV stream: {$filePath}");
        }

        // Skip BOM bytes if any
        if ($skipBytes > 0) {
            // Since we are reading from a converted stream, we need to be careful.
            // Actually, iconv filter might handle the BOM if it's part of the encoding.
            // But usually it's safer to skip if iconv doesn't consume it.
            // For UTF-16LE/BE, iconv usually handles it if the name is just 'UTF-16'.
            // If we use 'UTF-16LE', it might leave the BOM.
        }

        // Read header line
        $headerLine = fgets($handle);
        if (! $headerLine) {
            fclose($handle);
            throw new \Exception('CSV file is empty');
        }

        // Remove BOM if it leaked through (UTF-8 BOM is common)
        $headerLine = preg_replace('/^\xEF\xBB\xBF/', '', $headerLine);
        $headers = str_getcsv($headerLine);
        $headers = array_map('trim', $headers);

        // Count total rows (quick scan)
        $totalRows = 0;
        $tempHandle = fopen($filterPath, 'r');
        fgets($tempHandle); // Skip header
        while (fgets($tempHandle)) {
            $totalRows++;
        }
        fclose($tempHandle);
        $this->stats['total_rows'] = $totalRows;

        if ($progressCallback) {
            $progressCallback($totalRows, 0, 'Starting CSV import...');
        }

        // Process rows
        $rowNumber = 1;
        while (($line = fgets($handle)) !== false) {
            try {
                $rowData = str_getcsv($line);

                // Map row data to headers
                $mappedData = [];
                foreach ($headers as $index => $header) {
                    $value = $rowData[$index] ?? null;

                    if ($value !== null) {
                        $value = trim($value);
                        if ($value === '#N/A' || $value === '') {
                            $value = null;
                        }
                    }

                    $mappedData[$header] = $value;
                }

                if (! $dryRun) {
                    $this->importCustomer($mappedData, $defaultWorkspaceId);
                }

                $this->stats['imported']++;

                if ($progressCallback && $this->stats['imported'] % 50 === 0) {
                    $company = $mappedData['Firma 1'] ?? 'Unknown';
                    $progressCallback($totalRows, $this->stats['imported'], "Importing: {$company}");
                }
            } catch (\Exception $e) {
                $this->stats['errors']++;
                \Log::error("Error importing CSV row {$rowNumber}: ".$e->getMessage());
            }

            $rowNumber++;
        }

        fclose($handle);

        return $this->stats;
    }

    private function importFromExcel(
        string $filePath,
        int $defaultWorkspaceId,
        bool $dryRun,
        int $chunkSize,
        ?callable $progressCallback
    ): array {
        // Create a custom read filter to load data in chunks
        $chunkFilter = new class($chunkSize) implements \PhpOffice\PhpSpreadsheet\Reader\IReadFilter
        {
            private int $startRow = 1;

            private int $endRow = 1;

            private int $chunkSize;

            public function __construct(int $chunkSize)
            {
                $this->chunkSize = $chunkSize;
                $this->endRow = $chunkSize + 1; // +1 for header
            }

            public function readCell(string $columnAddress, int $row, string $worksheetName = ''): bool
            {
                return $row >= $this->startRow && $row <= $this->endRow;
            }

            public function setRows(int $startRow, int $endRow): void
            {
                $this->startRow = $startRow;
                $this->endRow = $endRow;
            }
        };

        $reader = new Xlsx;
        $reader->setReadDataOnly(true);
        $reader->setReadEmptyCells(false);
        $reader->setReadFilter($chunkFilter);

        // First, load just the header to get total rows
        $spreadsheet = $reader->load($filePath);
        $worksheet = $spreadsheet->getActiveSheet();
        $highestRow = $worksheet->getHighestDataRow();
        $this->stats['total_rows'] = $highestRow - 1;

        // Get headers
        $headers = [];
        $headerIterator = $worksheet->getRowIterator(1, 1);
        foreach ($headerIterator as $row) {
            $cellIterator = $row->getCellIterator();
            $cellIterator->setIterateOnlyExistingCells(false);

            foreach ($cellIterator as $cell) {
                $value = $cell->getValue();
                if ($value !== null && $value !== '') {
                    $headers[] = trim($value);
                }
            }
        }

        $spreadsheet->disconnectWorksheets();
        unset($spreadsheet);

        // Notify about total rows
        if ($progressCallback) {
            $progressCallback($this->stats['total_rows'], 0, 'Preparing import...');
        }

        // Process in chunks
        for ($startRow = 2; $startRow <= $highestRow; $startRow += $chunkSize) {
            $endRow = min($startRow + $chunkSize - 1, $highestRow);

            // Set filter to load only this chunk
            $chunkFilter->setRows($startRow, $endRow);

            // Reload file with chunk filter
            $spreadsheet = $reader->load($filePath);
            $worksheet = $spreadsheet->getActiveSheet();

            // Process rows in this chunk
            $rowIterator = $worksheet->getRowIterator($startRow, $endRow);

            foreach ($rowIterator as $row) {
                try {
                    $rowData = [];
                    $cellIterator = $row->getCellIterator();
                    $cellIterator->setIterateOnlyExistingCells(false);

                    $colIndex = 0;
                    foreach ($cellIterator as $cell) {
                        if ($colIndex >= count($headers)) {
                            break;
                        }

                        $value = $cell->getValue();

                        if ($value !== null) {
                            $value = trim((string) $value);
                            if ($value === '#N/A' || $value === '') {
                                $value = null;
                            }
                        }

                        $rowData[$headers[$colIndex]] = $value;
                        $colIndex++;
                    }

                    if (! $dryRun) {
                        $this->importCustomer($rowData, $defaultWorkspaceId);
                    }

                    $this->stats['imported']++;

                    // Update progress
                    if ($progressCallback && $this->stats['imported'] % 10 === 0) {
                        $company = $rowData['Firma 1'] ?? 'Unknown';
                        $message = "Importing: {$company}";
                        $progressCallback($this->stats['total_rows'], $this->stats['imported'], $message);
                    }
                } catch (\Exception $e) {
                    $this->stats['errors']++;
                    \Log::error('Error importing row '.$row->getRowIndex().': '.$e->getMessage());
                }
            }

            // Cleanup after each chunk
            $spreadsheet->disconnectWorksheets();
            unset($spreadsheet);
            gc_collect_cycles();
        }

        return $this->stats;
    }

    private function importCustomer(array $row, int $defaultWorkspaceId): void
    {
        // Map fields
        $company = $this->buildCompanyName($row);
        $name = $row['Firma 1'] ?? $company;
        $email = $row['Email'] ?? null;
        $phone = $row['Telefon'] ?? null;
        $fax = $row['Fax'] ?? null;
        $mobile = $row['Mobiltelefon'] ?? null;
        $website = $this->normalizeWebsite($row['Homepage'] ?? null);

        // Address
        $rawStreet = $row['Straße'] ?? null;
        $rawCity = $row['Ort'] ?? null;
        $postalCode = $row['PLZ'] ?? null;
        $countryCode = trim($row['Land'] ?? '');

        // Improve Country Detection from Postal Code Prefix
        if (empty($countryCode) && $postalCode) {
            if (preg_match('/^A[\s-]/i', $postalCode)) {
                $countryCode = 'AT';
            } elseif (preg_match('/^CH[\s-]/i', $postalCode)) {
                $countryCode = 'CH';
            } elseif (preg_match('/^PL[\s-]/i', $postalCode)) {
                $countryCode = 'PL';
            } elseif (preg_match('/^CZ[\s-]/i', $postalCode)) {
                $countryCode = 'CZ';
            } elseif (preg_match('/^F[\s-]/i', $postalCode)) {
                $countryCode = 'FR';
            } elseif (preg_match('/^NL[\s-]/i', $postalCode)) {
                $countryCode = 'NL';
            } elseif (preg_match('/^B[\s-]/i', $postalCode)) {
                $countryCode = 'BE';
            }
        }

        // Default to DE if still empty
        if (empty($countryCode)) {
            $countryCode = 'DE';
        }

        // HEURISTIC: Many customers are wrongly labeled as 'DE' in the CSV.
        // Use Email TLD and Phone Prefix as indicators for all supported countries.
        if ($countryCode === 'DE') {
            $email = strtolower($row['Email'] ?? '');
            $phone = $row['Telefon'] ?? '';

            $indicators = [
                'AT' => ['.at', '+43', '0043', '(0043)'],
                'CH' => ['.ch', '+41', '0041', '(0041)'],
                'CZ' => ['.cz', '+420', '00420', '(00420)'],
                'SK' => ['.sk', '+421', '00421', '(00421)'],
                'IT' => ['.it', '+39', '0039', '(0039)'],
                'FR' => ['.fr', '+33', '0033', '(0033)'],
                'NL' => ['.nl', '+31', '0031', '(0031)'],
                'BE' => ['.be', '+32', '0032', '(0032)'],
                'PL' => ['.pl', '+48', '0048', '(0048)'],
                'LU' => ['.lu', '+352', '00352', '(00352)'],
                'RO' => ['.ro', '+40', '0040', '(0040)'],
                'GE' => ['.ge', '+995', '00995', '(00995)'],
                'RS' => ['.rs', '+381', '00381', '(00381)'],
                'HR' => ['.hr', '+385', '00385', '(00385)'],
                'SI' => ['.si', '+386', '00386', '(00386)'],
                'HU' => ['.hu', '+36', '0036', '(0036)'],
                'DK' => ['.dk', '+45', '0045', '(0045)'],
                'ES' => ['.es', '+34', '0034', '(0034)'],
                'UK' => ['.uk', '.co.uk', '+44', '0044', '(0044)'],
                'GR' => ['.gr', '+30', '0030', '(0030)'],
                'PT' => ['.pt', '+351', '00351', '(00351)'],
                'IE' => ['.ie', '+353', '00353', '(00353)'],
                'NO' => ['.no', '+47', '0047', '(0047)'],
                'SE' => ['.se', '+46', '0046', '(0046)'],
                'FI' => ['.fi', '+358', '00358', '(00358)'],
                'TR' => ['.tr', '+90', '0090', '(0090)'],
            ];

            foreach ($indicators as $iso => $prefixes) {
                // Check Email TLD
                if (str_ends_with($email, $prefixes[0])) {
                    $countryCode = $iso;
                    break;
                }

                // Allow multiple TLDs for UK
                if ($iso === 'UK' && str_ends_with($email, $prefixes[1])) {
                    $countryCode = $iso;
                    break;
                }

                // Check Phone prefixes
                $phonePrefixes = $iso === 'UK' ? array_slice($prefixes, 2) : array_slice($prefixes, 1);
                foreach ($phonePrefixes as $p) {
                    if (str_starts_with($phone, $p)) {
                        $countryCode = $iso;
                        break 2;
                    }
                }
            }
        }

        // Clean Address Data
        [$street, $city, $postalCode] = $this->cleanAddressData($rawStreet, $rawCity, $postalCode, $countryCode);

        // Map "Deutschland" or "GERMANY" to "DE" if full names used
        $countryCode = $this->normalizeCountryCode($countryCode);

        // DE ZIP Padding: If it's still DE and ZIP is 1-4 digits, pad with leading zeros (German PLZs are always 5 digits)
        if ($countryCode === 'DE' && $postalCode && preg_match('/^\d{1,4}$/', $postalCode)) {
            $postalCode = str_pad($postalCode, 5, '0', STR_PAD_LEFT);
        }

        // Country & Workspace
        $addressCountryId = $this->countryMapping[$countryCode] ?? $this->countryMapping['DE'];

        // Determine workspace from address country
        $workspaceId = $this->workspaceMapping[$addressCountryId] ?? $defaultWorkspaceId;

        // Get the workspace's country (managing country)
        $workspace = \Src\Domain\Workspace\Entities\Workspace::find($workspaceId);
        $customerCountryId = $workspace ? $workspace->country_id : $addressCountryId;

        // Industry
        $industryCode = $row['Hauptbranche'] ?? null;
        $industryId = null;
        if ($industryCode) {
            $industryId = $this->industryMapping[$industryCode] ?? null;
        }

        // Create or update customer using company+workspace as unique identifier
        // Fallback to email if company is empty
        $uniqueFields = ! empty($company)
            ? ['company' => $company, 'workspace_id' => $workspaceId]
            : ['email' => $email, 'workspace_id' => $workspaceId];

        $customer = Customer::updateOrCreate(
            $uniqueFields,
            [
                'name' => $name,
                'company' => $company,
                'email' => $email,
                'phone' => $phone,
                'fax' => $fax,
                'mobile' => $mobile,
                'website' => $website,
                'country_id' => $customerCountryId, // Workspace country
                'industry_id' => $industryId,
                'customer_type_id' => null, // Skipping Adressart
                'lead_id' => null, // Skipping Vertreter
                'is_active' => true,
                'is_prospect' => false,
            ]
        );

        // Update or create address
        if ($street || $city || $postalCode) {
            CustomerAddress::updateOrCreate(
                [
                    'customer_id' => $customer->id,
                    'address_type' => AddressType::Both,
                ],
                [
                    'street' => $street,
                    'city' => $city,
                    'postal_code' => $postalCode,
                    'country_id' => $addressCountryId, // Physical address country
                    'is_default' => true,
                ]
            );

            // Assign region based on postal code
            $this->regionAssignmentService->assignRegionToCustomer(
                $customer->id,
                $postalCode,
                $addressCountryId
            );

            // Attempt Geocoding asynchronously
            // GeocodeCustomerJob::dispatch($customer->id);
        }
        // Import revenue data
        $this->importRevenue($customer->id, $row);
    }

    private function cleanAddressData(?string $street, ?string $city, ?string $postalCode, string $countryCode = ''): array
    {
        if ($street) {
            // Remove apartment/door numbers (e.g., "Street 1/2", "Street 10 / 5", "Street 8-10/104")
            $street = preg_replace('/\s*\/.*$/', '', $street);

            // Remove "Nr." (e.g., "Unterbergen Nr. 65" -> "Unterbergen 65")
            $street = preg_replace('/\s+Nr\.?\s*/i', ' ', $street);

            // Fix "Name - Name" spacing (e.g. "Hans - Brudel" -> "Hans-Brudel")
            $street = preg_replace('/\s+-\s+/', '-', $street);

            if ($countryCode === 'NL') {
                // Remove specific NL noise using regex for "STR. 00040" etc if needed ??
                // "HOOLSTRAAT 00040" -> "HOOLSTRAAT 40"
                $street = preg_replace('/(\D+)\s+0+(\d+)/', '$1 $2', $street);

                // Fix "Streetname12" -> "Streetname 12" (Missing space)
                $street = preg_replace('/([a-z])(\d+)/i', '$1 $2', $street);
            }

            $street = trim($street);
        }

        if ($city) {
            // Remove state suffix (e.g., "City /OÖ", "City / Tirol")
            $city = preg_replace('/\s*\/.*$/', '', $city);

            // Remove text in parentheses (e.g., "Wien (Stadt)")
            $city = preg_replace('/\s*\(.*\)/', '', $city);

            // Remove specific Austrian suffixes (e.g., "Kirchbach in Stmk.")
            $city = preg_replace('/\s+(in Stmk\.?|in Osttirol|bei Salzburg|am Walde)\b/i', '', $city);

            // Fix "St.Name" spacing (e.g., "St.Johann" -> "St. Johann")
            $city = preg_replace('/St\.([A-Z])/', 'St. $1', $city);

            // Fix specific known typos or issues (optional)
            $city = str_replace(['Klangenfurt'], ['Klagenfurt'], $city);

            // --- NL Specific Cleaning ---
            if ($countryCode === 'NL') {
                // Remove "- NIEDERLANDE"
                $city = preg_replace('/\s*-\s*NIEDERLANDE/i', '', $city);

                // Remove Province Suffixes (OV, NB, etc at end of string)
                $city = preg_replace('/\s+(OV|NB|LB|GL|UT|NH|ZH|ZE|NB|L|DR|GR|FL)$/', '', $city);

                // Handle "XX City" or "XX, City" or "XX'City" (Postal code letters in city field)
                if (preg_match('/^([A-Z]{2})[,\s\W]+\s*(.*)$/', $city, $matches)) {
                    $suffix = $matches[1];
                    $realCity = $matches[2];

                    $city = $realCity;

                    // Append letters to Zip if Zip is 4 digits
                    if ($postalCode && preg_match('/^\d{4}$/', $postalCode)) {
                        $postalCode = $postalCode.' '.$suffix;
                    }
                }

                // Format Zip: "1234AB" -> "1234 AB"
                if ($postalCode && preg_match('/^(\d{4})([A-Z]{2})$/', $postalCode, $matches)) {
                    $postalCode = $matches[1].' '.$matches[2];
                }
            }

            // --- Generic Country Prefix Cleaning (DE, FR, IT, PL, AT, LU, BE, UK, DK, ES, CZ, SK, HU, SI, HR, RO, BG) ---
            if (in_array($countryCode, ['DE', 'FR', 'IT', 'PL', 'AT', 'LU', 'BE', 'UK', 'DK', 'ES', 'CZ', 'SK', 'HU', 'SI', 'HR', 'RO', 'BG'])) {
                if ($postalCode) {
                    // Remove "D-", "F-", "I-", "PL-", "B-" prefix
                    // e.g. "D-8000" -> "8000"
                    $postalCode = preg_replace('/^([A-Z]{1,2})\s?-\s?/', '', $postalCode);
                    $postalCode = trim($postalCode);
                }
            }

            // --- CH Specific Cleaning ---
            if ($countryCode === 'CH') {
                if ($postalCode) {
                    // Remove "CH-" prefix and leading hyphens (e.g. "CH-8000" -> "8000", "- 4901" -> "4901")
                    $postalCode = preg_replace('/^(CH|[\s-])+/', '', $postalCode);
                    $postalCode = trim($postalCode);
                }
            }

            $city = trim($city);
        }

        // CH Street Cleaning (Needs to happen if street exists)
        if ($street && $countryCode === 'CH') {
            // Replace 'ß' with 'ss' (Swiss standard)
            $street = str_replace('ß', 'ss', $street);

            // Expand "str." to "strasse"
            $street = preg_replace('/str\./i', 'strasse', $street);
        }

        // PL Specific Cleaning
        if ($countryCode === 'PL') {
            if ($street) {
                // Remove "ul." prefix
                $street = preg_replace('/^ul\.\s*/i', '', $street);
            }
            if ($postalCode) {
                // Format "00-000", "00 000", "00000" -> "00-000"
                if (preg_match('/^(\d{2})[\s-]?(\d{3})$/', $postalCode, $matches)) {
                    $postalCode = $matches[1].'-'.$matches[2];
                }
            }
            if ($city) {
                // Remove "Polska"
                $city = str_ireplace(' Polska', '', $city);
                $city = trim($city);
            }
        }

        // IT Specific Cleaning
        if ($countryCode === 'IT') {
            if ($city) {
                // Remove " - Province", ", Italy", ", Italia"
                $city = preg_replace('/([\s,-]+)(Italy|Italia|Bozen|Bolzano|Perugia|[A-Z]{2})$/i', '', $city);
                // Remove text in parentheses inside city? e.g. "City (Prov)"
                $city = preg_replace('/\s*\(.*\)/', '', $city);
                $city = trim($city);
            }
            if ($street) {
                // South Tyrol german streets
                $street = str_replace('ß', 'ss', $street);
            }
        }

        return [$street, $city, $postalCode];
    }

    private function buildCompanyName(array $row): string
    {
        $firma1 = trim($row['Firma 1'] ?? '');
        $firma2 = trim($row['Firma 2'] ?? '');

        if ($firma1 && $firma2) {
            return $firma1.' '.$firma2;
        }

        return $firma1 ?: $firma2 ?: 'Unknown Company';
    }

    private function normalizeWebsite(?string $website): ?string
    {
        if (! $website) {
            return null;
        }

        $website = trim($website);

        // Add https:// if missing protocol
        if (! preg_match('/^https?:\/\//i', $website)) {
            $website = 'https://'.$website;
        }

        return $website;
    }

    private function importRevenue(int $customerId, array $row): void
    {
        // Revenue years: 2010A-2025A
        for ($year = 2010; $year <= 2025; $year++) {
            $revenueKey = "{$year}A";
            $revenueValue = $row[$revenueKey] ?? null;

            // Offer volume years: 2020B-2025B (only for 2020-2025)
            $offerVolumeKey = "{$year}B";
            $offerVolumeValue = null;
            if ($year >= 2020 && $year <= 2025) {
                $offerVolumeValue = $row[$offerVolumeKey] ?? null;
            }

            // Convert to numeric
            $revenue = $this->parseNumeric($revenueValue);
            $offerVolume = $this->parseNumeric($offerVolumeValue);

            // Only create record if at least one value is non-zero and non-null
            $hasValue = ($revenue !== null && $revenue != 0) || ($offerVolume !== null && $offerVolume != 0);

            if ($hasValue) {
                CustomerYearlyRevenue::updateOrCreate(
                    [
                        'customer_id' => $customerId,
                        'year' => $year,
                    ],
                    [
                        'revenue' => $revenue,
                        'offer_volume' => $offerVolume,
                        'currency_code' => 'EUR',
                    ]
                );
            }
        }
    }

    private function parseNumeric($value): ?float
    {
        if ($value === null || $value === '' || $value === '#N/A') {
            return null;
        }

        // Remove any non-numeric characters except . and -
        $cleaned = preg_replace('/[^0-9.\-]/', '', $value);

        return $cleaned !== '' ? (float) $cleaned : null;
    }

    private function normalizeCountryCode(string $code): string
    {
        $code = strtoupper(trim($code));

        // Map common full names to ISO codes
        $map = [
            'DEUTSCHLAND' => 'DE',
            'GERMANY' => 'DE',
            'ÖSTERREICH' => 'AT',
            'AUSTRIA' => 'AT',
            'SCHWEIZ' => 'CH',
            'SWITZERLAND' => 'CH',
            'SUISSE' => 'CH',
            'ITALIEN' => 'IT',
            'ITALY' => 'IT',
            'FRANKREICH' => 'FR',
            'FRANCE' => 'FR',
            'POLEN' => 'PL',
            'POLAND' => 'PL',
            'TSCHECHIEN' => 'CZ',
            'CZECH REPUBLIC' => 'CZ',
            'NIEDERLANDE' => 'NL',
            'NETHERLANDS' => 'NL',
            'BELGIEN' => 'BE',
            'BELGIUM' => 'BE',
            'KROATIEN' => 'HR',
            'CROATIA' => 'HR',
            'SLOWENIEN' => 'SI',
            'SLOVENIA' => 'SI',
            'UNGARN' => 'HU',
            'HUNGARY' => 'HU',
            'DÄNEMARK' => 'DK',
            'DENMARK' => 'DK',
            'SPANIEN' => 'ES',
            'SPAIN' => 'ES',
            'VEREINIGTES KÖNIGREICH' => 'UK',
            'UNITED KINGDOM' => 'UK',
            'RUMÄNIEN' => 'RO',
            'ROMANIA' => 'RO',
            'GEORGIEN' => 'GE',
            'GEORGIA' => 'GE',
            'SERBIEN' => 'RS',
            'SERBIA' => 'RS',
            'GRIECHENLAND' => 'GR',
            'GREECE' => 'GR',
            'PORTUGAL' => 'PT',
            'IRLAND' => 'IE',
            'IRELAND' => 'IE',
            'NORWEGEN' => 'NO',
            'NORWAY' => 'NO',
            'SCHWEDEN' => 'SE',
            'SWEDEN' => 'SE',
            'FINNLAND' => 'FI',
            'FINLAND' => 'FI',
            'TÜRKEI' => 'TR',
            'TURKEY' => 'TR',
        ];

        return $map[$code] ?? $code;
    }

    public function getStats(): array
    {
        return $this->stats;
    }
}
