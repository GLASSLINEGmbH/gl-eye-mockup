<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

final class RegionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('Seeding aggregated German regions using precise GeoJSON boundaries...');

        $path = base_path('geojson-data/de.json');
        if (! file_exists($path)) {
            $this->command->error('GeoJSON file not found at: '.$path);

            return;
        }

        $geoJson = json_decode(file_get_contents($path), true);
        $features = $geoJson['features'];
        $germanyId = 1;

        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('postal_codes')->truncate();
        DB::table('regions')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // Mapping from aggregated territories to the actual state features
        $territoryMappings = [
            'Nord 1' => [
                'states' => ['Mecklenburg-Vorpommern', 'Schleswig-Holstein', 'Hamburg', 'Bremen'],
                'plz_prefixes' => ['17', '18', '19', '20', '21', '22', '23', '24', '25', '26', '27', '28', '29'],
            ],
            'Nord 2' => [
                'states' => ['Niedersachsen'],
                'plz_prefixes' => ['30', '31', '32', '33', '38', '48', '49'],
            ],
            'Ost' => [
                'states' => ['Berlin', 'Brandenburg', 'Sachsen', 'Sachsen-Anhalt'],
                'plz_prefixes' => [
                    '01', '02', '03', '04', '05', '06', '07', '08', '09',
                    '10', '11', '12', '13', '14', '15', '16', '39',
                ],
            ],
            'West' => [
                'states' => ['Nordrhein-Westfalen', 'Rheinland-Pfalz', 'Saarland'],
                'plz_prefixes' => [
                    '40', '41', '42', '43', '44', '45', '46', '47',
                    '50', '51', '52', '53', '54', '55', '56', '58',
                    '62', '66', '67',
                ],
            ],
            'Mitte' => [
                'states' => ['Hessen', 'Thüringen'],
                'plz_prefixes' => [
                    '34', '35', '36', '37',
                    '57', '59',
                    '60', '61', '63', '64', '65',
                    '98', '99',
                ],
            ],
            'Süd-West' => [
                'states' => ['Baden-Württemberg'],
                'plz_prefixes' => [
                    '68', '69',
                    '70', '71', '72', '73', '74', '75', '76', '77', '78', '79',
                    '88', '89',
                    '97',
                ],
            ],
            'Süd-Ost' => [
                'states' => ['Bayern'],
                'plz_prefixes' => [
                    '80', '81', '82', '83', '84', '85', '86', '87',
                    '90', '91', '92', '93', '94', '95', '96',
                ],
            ],
        ];

        foreach ($territoryMappings as $territoryName => $data) {
            // Find all matching state features and combine their geometries into a FeatureCollection
            $combinedFeatures = array_values(array_filter($features, function ($feature) use ($data) {
                return in_array($feature['properties']['name'], $data['states']);
            }));

            // Create a single MultiFeature or FeatureCollection for the territory
            $boundaryGeoJson = [
                'type' => 'FeatureCollection',
                'features' => $combinedFeatures,
                'properties' => ['name' => $territoryName],
            ];

            $regionId = DB::table('regions')->insertGetId([
                'name' => $territoryName,
                'country_id' => $germanyId,
                'boundary_geojson' => json_encode($boundaryGeoJson),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach ($data['plz_prefixes'] as $prefix) {
                // Ensure 5-digit format
                $start = str_pad($prefix, 5, '0', STR_PAD_RIGHT);
                $end = str_pad($prefix, 5, '9', STR_PAD_RIGHT);

                DB::table('postal_codes')->insert([
                    'region_id' => $regionId,
                    'start_code' => $start,
                    'end_code' => $end,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        $this->command->info('7 aggregated territories seeded successfully with precise GeoJSON state boundaries.');
    }
}
