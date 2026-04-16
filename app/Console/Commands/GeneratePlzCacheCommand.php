<?php

/**
 * Pre-process the large GeoJSON file into a lightweight PLZ cache
 * This script should be run once to generate the cache file
 * Usage: php artisan plz:generate-cache
 */

namespace App\Console\Commands;

use Illuminate\Console\Command;

class GeneratePlzCacheCommand extends Command
{
    protected $signature = 'plz:generate-cache';

    protected $description = 'Generate PLZ centroid cache from GeoJSON file';

    public function handle(): int
    {
        $this->info('Generating PLZ cache from GeoJSON file...');

        $geoJsonPath = public_path('geojson/PLZ_Gebiete_2313071530551189147.geojson');
        $cachePath = storage_path('app/plz_cache.json');

        if (! file_exists($geoJsonPath)) {
            $this->error("GeoJSON file not found: {$geoJsonPath}");

            return self::FAILURE;
        }

        $this->warn('This may take a while and use significant memory...');

        try {
            // Increase memory limit for this operation
            ini_set('memory_limit', '2G');

            $content = file_get_contents($geoJsonPath);
            $this->info('File loaded into memory...');

            $data = json_decode($content, true);
            unset($content); // Free memory

            if (! $data || ! isset($data['features'])) {
                $this->error('Invalid GeoJSON structure');

                return self::FAILURE;
            }

            $this->info('Processing '.count($data['features']).' features...');

            $cache = [];
            $progressBar = $this->output->createProgressBar(count($data['features']));
            $progressBar->start();

            foreach ($data['features'] as $feature) {
                if (! isset($feature['properties']['plz']) || ! isset($feature['geometry']['coordinates'])) {
                    $progressBar->advance();

                    continue;
                }

                $plz = $this->normalizePlz((string) $feature['properties']['plz']);

                $centroid = $this->calculateCentroid(
                    $feature['geometry']['coordinates'],
                    $feature['geometry']['type'] ?? 'Polygon'
                );

                if ($centroid) {
                    $cache[$plz] = $centroid;
                }

                $progressBar->advance();
            }

            $progressBar->finish();
            $this->newLine(2);

            // Save cache
            file_put_contents($cachePath, json_encode($cache, JSON_PRETTY_PRINT));

            $cacheSize = filesize($cachePath);
            $this->info('✅ Cache generated successfully!');
            $this->info('PLZ entries: '.count($cache));
            $this->info("Cache file: {$cachePath}");
            $this->info('Cache size: '.round($cacheSize / 1024, 2).' KB');

            return self::SUCCESS;
        } catch (\Exception $e) {
            $this->error('Failed to generate cache: '.$e->getMessage());

            return self::FAILURE;
        }
    }

    private function calculateCentroid(array $coordinates, string $type): ?array
    {
        $points = [];

        if ($type === 'Polygon') {
            // Polygon: coordinates[0] is the outer ring
            $points = $coordinates[0] ?? [];
        } elseif ($type === 'MultiPolygon') {
            // MultiPolygon: coordinates[0][0] is the outer ring of the first polygon
            // To be more accurate for complex shapes, we take points from all polygons' outer rings
            foreach ($coordinates as $polygon) {
                if (isset($polygon[0]) && is_array($polygon[0])) {
                    $points = array_merge($points, $polygon[0]);
                }
            }
        }

        $count = count($points);
        if ($count === 0) {
            return null;
        }

        $lngSum = 0;
        $latSum = 0;
        $validPoints = 0;

        foreach ($points as $point) {
            if (! isset($point[0], $point[1]) || ! is_numeric($point[0]) || ! is_numeric($point[1])) {
                continue;
            }
            $lngSum += $point[0];
            $latSum += $point[1];
            $validPoints++;
        }

        if ($validPoints === 0) {
            return null;
        }

        return [
            'lat' => round($latSum / $validPoints, 8),
            'lng' => round($lngSum / $validPoints, 8),
        ];
    }

    private function normalizePlz(string $plz): string
    {
        return ltrim(str_replace(' ', '', $plz), '0') ?: '0';
    }
}
