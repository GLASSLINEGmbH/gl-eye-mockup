<?php

declare(strict_types=1);

namespace Src\Domain\Catalog\Seeders;

use Illuminate\Database\Seeder;
use Src\Domain\Catalog\Entities\UnitOfMeasure;

/**
 * Seeds Units of Measure (Pieces, Meters, etc.)
 * with full translations for all 10 locales.
 */
class UnitOfMeasureSeeder extends Seeder
{
    private const LOCALES = ['de', 'en', 'cs', 'fr', 'it', 'ka', 'ro', 'bg', 'pl', 'ru'];

    public function run(): void
    {
        $this->command?->info('Seeding Units of Measure with ALL locales...');

        $units = [
            [
                'code' => 'stk',
                'symbol' => 'Stk',
                'conversion_factor' => 1.0000,
                'translations' => [
                    'de' => ['name' => 'Stück', 'symbol' => 'Stk'],
                    'en' => ['name' => 'Piece', 'symbol' => 'pcs'],
                    'cs' => ['name' => 'Kus', 'symbol' => 'ks'],
                    'fr' => ['name' => 'Pièce', 'symbol' => 'pc'],
                    'it' => ['name' => 'Pezzo', 'symbol' => 'pz'],
                    'ka' => ['name' => 'ცალი', 'symbol' => 'ცალი'],
                    'ro' => ['name' => 'Bucată', 'symbol' => 'buc'],
                    'bg' => ['name' => 'Брой', 'symbol' => 'бр.'],
                    'pl' => ['name' => 'Sztuka', 'symbol' => 'szt'],
                    'ru' => ['name' => 'Штука', 'symbol' => 'шт.'],
                ],
            ],
            [
                'code' => 'm',
                'symbol' => 'm',
                'conversion_factor' => 1.0000,
                'translations' => [
                    'de' => ['name' => 'Meter', 'symbol' => 'm'],
                    'en' => ['name' => 'Meter', 'symbol' => 'm'],
                    'cs' => ['name' => 'Metr', 'symbol' => 'm'],
                    'fr' => ['name' => 'Mètre', 'symbol' => 'm'],
                    'it' => ['name' => 'Metro', 'symbol' => 'm'],
                    'ka' => ['name' => 'მეტრი', 'symbol' => 'მ'],
                    'ro' => ['name' => 'Metru', 'symbol' => 'm'],
                    'bg' => ['name' => 'Метър', 'symbol' => 'м'],
                    'pl' => ['name' => 'Metr', 'symbol' => 'm'],
                    'ru' => ['name' => 'Метр', 'symbol' => 'м'],
                ],
            ],
            [
                'code' => 've',
                'symbol' => 'VE',
                'conversion_factor' => 1.0000,
                'translations' => [
                    'de' => ['name' => 'Verpackungseinheit', 'symbol' => 'VE'],
                    'en' => ['name' => 'Packaging Unit', 'symbol' => 'PU'],
                    'cs' => ['name' => 'Balicí jednotka', 'symbol' => 'BJ'],
                    'fr' => ['name' => 'Unité d\'emballage', 'symbol' => 'UE'],
                    'it' => ['name' => 'Unità di imballaggio', 'symbol' => 'UI'],
                    'ka' => ['name' => 'შესაფუთი ერთეული', 'symbol' => 'შესაფუთი ერთეული'],
                    'ro' => ['name' => 'Unitate de ambalare', 'symbol' => 'UA'],
                    'bg' => ['name' => 'Опаковъчна единица', 'symbol' => 'ОЕ'],
                    'pl' => ['name' => 'Jednostka opakowania', 'symbol' => 'JO'],
                    'ru' => ['name' => 'Упаковочная единица', 'symbol' => 'УЕ'],
                ],
            ],
            [
                'code' => 'm2',
                'symbol' => 'm²',
                'conversion_factor' => 1.0000,
                'translations' => [
                    'de' => ['name' => 'Quadratmeter', 'symbol' => 'm²'],
                    'en' => ['name' => 'Square Meter', 'symbol' => 'm²'],
                    'cs' => ['name' => 'Čtvereční metr', 'symbol' => 'm²'],
                    'fr' => ['name' => 'Mètre carré', 'symbol' => 'm²'],
                    'it' => ['name' => 'Metro quadrato', 'symbol' => 'm²'],
                    'ka' => ['name' => 'კვადრატული მეტრი', 'symbol' => 'მ²'],
                    'ro' => ['name' => 'Metru pătrat', 'symbol' => 'm²'],
                    'bg' => ['name' => 'Квадратен метър', 'symbol' => 'м²'],
                    'pl' => ['name' => 'Metr kwadratowy', 'symbol' => 'm²'],
                    'ru' => ['name' => 'Квадратный метр', 'symbol' => 'м²'],
                ],
            ],
        ];

        foreach ($units as $unitData) {
            $baseTranslations = $unitData['translations']['de'];
            $fullTranslations = [];
            foreach (self::LOCALES as $locale) {
                $fullTranslations[$locale] = $unitData['translations'][$locale] ?? $baseTranslations;
            }

            $unit = UnitOfMeasure::firstOrNew(['code' => $unitData['code']]);
            $unit->fill([
                'code' => $unitData['code'],
                'symbol' => $unitData['symbol'],
                'conversion_factor' => $unitData['conversion_factor'],
                'translations' => $fullTranslations,
            ]);
            $unit->save();

            $this->command?->info("  ✓ Unit: {$unitData['code']}");
        }

        $this->command?->info('✓ UnitOfMeasure seeding complete with ALL 10 locales!');
    }
}
