<?php

declare(strict_types=1);

namespace Src\Infrastructure\Catalog\Services;

use Illuminate\Support\Facades\Log;
use PhpOffice\PhpSpreadsheet\IOFactory;

/**
 * Service to parse XLSX files for product import.
 */
final class XlsxParserService
{
    /**
     * Column name mappings for normalization.
     */
    private const COLUMN_MAPPINGS = [
        // Article Number variants
        'article number' => 'article_number',
        'artikelnummer' => 'article_number',
        'art.nr.' => 'article_number',
        'art. nr.' => 'article_number',
        'article_number' => 'article_number',
        'sku' => 'article_number',
        'article-number' => 'article_number',

        // Name variants
        'name' => 'name',
        'bezeichnung' => 'name',
        'variant name' => 'name',
        'variantenname' => 'name',

        // Product Name (Grouping)
        'product name' => 'product_name',
        'produktname' => 'product_name',

        // Description variants
        'description' => 'product_description',
        'product description' => 'product_description',
        'beschreibung' => 'product_description',
        'produktbeschreibung' => 'product_description',

        // Unit variants
        'unit' => 'unit',
        'einheit' => 'unit',
        've' => 'unit',
        'vpe' => 'unit',

        // Price variants
        'price' => 'price',
        'preis' => 'price',
        'price per linear meter / piece' => 'price',
        'price per linear meter' => 'price',

        // Dimension variants
        'length' => 'delivery_length',
        'delivery length' => 'delivery_length',
        'lieferlänge' => 'delivery_length',
        'länge' => 'delivery_length',

        'height' => 'height',
        'höhe' => 'height',

        'width' => 'width',
        'breite' => 'width',

        // Surface finish
        'surface' => 'surface_finish',
        'surface finish' => 'surface_finish',
        'oberfläche' => 'surface_finish',
        'finish' => 'surface_finish',

        // Profile type
        'profile type' => 'profile_type',
        'profiltyp' => 'profile_type',
        'profil' => 'profile_type',

        // Connection
        'connection' => 'connection',
        'anbindung' => 'connection',

        // Glass thickness
        'glass thickness' => 'glass_thickness',
        'glasstärke' => 'glass_thickness',

        // Image
        'image' => 'image',
        'bild' => 'image',
    ];

    /**
     * Parse an XLSX file and return structured data.
     *
     * @return array{headers: array, rows: array}
     */
    public function parseFile(string $filePath): array
    {
        if (! file_exists($filePath)) {
            Log::error("XLSX file not found: {$filePath}");

            return ['headers' => [], 'rows' => []];
        }

        try {
            $spreadsheet = IOFactory::load($filePath);
            $worksheet = $spreadsheet->getActiveSheet();
            $data = $worksheet->toArray();

            if (empty($data)) {
                Log::warning("Empty XLSX file: {$filePath}");

                return ['headers' => [], 'rows' => []];
            }

            // First row is headers
            $rawHeaders = array_shift($data);
            $headers = $this->normalizeHeaders($rawHeaders);

            Log::debug("Parsed headers from {$filePath}: ".json_encode($headers));

            // Process data rows
            $rows = [];
            $skipped = 0;
            foreach ($data as $rowIndex => $rowData) {
                $row = $this->processRow($rowData, $headers);

                // Skip empty rows or rows without article number
                if (empty($row)) {
                    $skipped++;
                    Log::debug('Row '.($rowIndex + 2).' skipped: empty row');

                    continue;
                }

                if (empty($row['article_number'])) {
                    $skipped++;
                    Log::debug('Row '.($rowIndex + 2).' skipped: no article_number. Row data: '.json_encode(array_slice($row, 0, 5)));

                    continue;
                }

                $rows[] = $row;
            }

            Log::info("Parsed {$filePath}: ".count($rows)." valid rows, {$skipped} skipped");

            return [
                'headers' => $headers,
                'rows' => $rows,
            ];
        } catch (\Exception $e) {
            Log::error("Error parsing XLSX {$filePath}: ".$e->getMessage());

            return ['headers' => [], 'rows' => []];
        }
    }

    /**
     * Normalize headers to canonical column names.
     */
    private function normalizeHeaders(array $rawHeaders): array
    {
        $normalized = [];

        foreach ($rawHeaders as $index => $header) {
            if ($header === null) {
                continue;
            }

            $headerLower = strtolower(trim((string) $header));

            // Check if we have a mapping for this header
            if (isset(self::COLUMN_MAPPINGS[$headerLower])) {
                $normalized[$index] = self::COLUMN_MAPPINGS[$headerLower];
            } else {
                // Convert to snake_case for unknown headers
                $normalized[$index] = $this->toSnakeCase($header);
            }
        }

        return $normalized;
    }

    /**
     * Process a single row of data.
     */
    private function processRow(array $rowData, array $headers): array
    {
        $row = [];

        foreach ($headers as $index => $columnName) {
            $value = $rowData[$index] ?? null;

            if ($value !== null) {
                $row[$columnName] = trim((string) $value);
            }
        }

        return $row;
    }

    /**
     * Convert a string to snake_case.
     */
    private function toSnakeCase(string $value): string
    {
        $value = trim($value);
        $value = preg_replace('/[^a-zA-Z0-9]+/', '_', $value);
        $value = preg_replace('/([a-z])([A-Z])/', '$1_$2', $value);
        $value = strtolower($value);
        $value = trim($value, '_');

        return $value;
    }
}
