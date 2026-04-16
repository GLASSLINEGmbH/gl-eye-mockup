<?php

declare(strict_types=1);

namespace Src\Domain\Catalog\Seeders;

use Illuminate\Database\Seeder;
use Src\Domain\Catalog\Entities\Category;
use Src\Domain\Catalog\Entities\Collection;
use Src\Domain\Catalog\Enums\CategoryType;
use Src\Domain\Catalog\Enums\CollectionType;

/**
 * Seeds General Categories (Glasgeländer, Aluminiumgeländer, etc.)
 * and their Systems/Collections with full translations for all 10 locales.
 */
final class SystemsAndCategoriesSeeder extends Seeder
{
    private const LOCALES = ['de', 'en', 'cs', 'fr', 'it', 'ka', 'ro', 'bg', 'pl', 'ru'];

    private const SYSTEM_OFFER_TEXTS = [
        'balardo-core' => <<<'TEXT'
BALARDO core:
MIT "ALLGEMEINEM BAUAUFSICHTLICHEM PRÜFZEUGNIS"
und "GEPRÜFTER GLASTYPENSTATIK" für ein Höchstmaß an Sicherheit.

Hinweis: Das Angebot zu diesen Systembestandteilen beinhaltet KEIN Glas,
sofern nicht separat ausgewiesen, sowie keine Befestigungsmittel (Dübel)
und keine Montage.
Im Auftragsfall sind ggf. Zeichnungen mit allen notwendigen Maßen der
Bestellung beizulegen.
Unsere Glasdicken gem. Angebot sind Empfehlungen und bauseits gem.
unserer Typenstatik bzw. Einsatz- u. Bemessungstabelle in Abhängigkeit
Ihrer Einbausituation (Glasmaße, Wind-, Holm-, Flächenlast) zu prüfen!

Hinweis zur Oberfläche:
Bei sämtlichen eloxierten bzw. beschichteten Oberflächen kann es
produktionsbedingt zu Farbunterschieden kommen. Diese sind technisch
nicht vermeidbar und stellen somit auch keinen Reklamationsgrund dar.

Bei Änderungen in Menge und / oder Format behalten wir uns eine
Preiskorrektur vor. Das Angebot gilt nur bei Übermittlung des
Gesamtauftrages.
Angebots- / Preisgültigkeit: 30 Tage. Zahlungsvereinbarung per Rechnung
vorbehaltlich einer positiven Bonitätsprüfung.

****Anlieferung nur bis Bordsteinkante****
Bitte beachten Sie, dass Sie eine bauseitige Abladehilfe (Stapler/Kran)
benötigen!
TEXT,
        'balardo-core-hd' => <<<'TEXT'
BALARDO core hd:
mit "ALLGEMEINEM BAUAUFSICHTLICHEM PRÜFZEUGNIS"
und "GEPRÜFTER GLASTYPENSTATIK" für ein Höchstmaß an Sicherheit

Hinweis: Das Angebot zu diesen Systembestandteilen beinhaltet KEIN Glas,
sofern nicht separat ausgewiesen, sowie keine Befestigungsmittel (Dübel)
und keine Montage.
Im Auftragsfall sind ggf. Zeichnungen mit allen notwendigen Maßen der
Bestellung beizulegen.
Unsere Glasdicken gem. Angebot sind Empfehlungen und bauseits gem.
unserer Typenstatik bzw. Einsatz- u. Bemessungstabelle in Abhängigkeit
Ihrer Einbausituation (Glasmaße, Wind-, Holm-, Flächenlast) zu prüfen!

Hinweis zur Oberfläche:
Bei sämtlichen eloxierten bzw. beschichteten Oberflächen kann es
produktionsbedingt zu Farbunterschieden kommen. Diese sind technisch
nicht vermeidbar und stellen somit auch keinen Reklamationsgrund dar.

Bei Änderungen in Menge und / oder Format behalten wir uns eine
Preiskorrektur vor. Das Angebot gilt nur bei Übermittlung des
Gesamtauftrages.
Angebots- / Preisgültigkeit: 30 Tage. Zahlungsvereinbarung per Rechnung
vorbehaltlich einer positiven Bonitätsprüfung.

****Anlieferung nur bis Bordsteinkante****
Bitte beachten Sie, dass Sie eine bauseitige Abladehilfe (Stapler/Kran)
benötigen!
TEXT,
        'balardo-steel' => <<<'TEXT'
BALARDO steel:
Mit "ALLGEMEINEM BAUAUFSICHTLICHEM PRÜFZEUGNIS" und "GEPRÜFTER
GLASTYPENSTATIK" für ein Höchstmaß an Sicherheit.

Hinweis: Das Angebot zu diesen Systembestandteilen beinhaltet KEIN Glas,
sofern nicht separat ausgewiesen, sowie keine Befestigungsmittel (Dübel)
und keine Montage.
Im Auftragsfall sind ggf. Zeichnungen mit allen notwendigen Maßen der
Bestellung beizulegen.
Unsere Glasdicken gem. Angebot sind Empfehlungen und bauseits gem.
unserer Typenstatik bzw. Einsatz- u. Bemessungstabelle in Abhängigkeit
Ihrer Einbausituation (Glasmaße, Wind-, Holm-, Flächenlast) zu prüfen!

Hinweis zur Oberfläche:
Bei sämtlichen eloxierten bzw. beschichteten Oberflächen kann es
produktionsbedingt zu Farbunterschieden kommen. Diese sind technisch
nicht vermeidbar und stellen somit auch keinen Reklamationsgrund dar.

Bei Änderungen in Menge und / oder Format behalten wir uns eine
Preiskorrektur vor. Das Angebot gilt nur bei Übermittlung des
Gesamtauftrages.
Angebots- / Preisgültigkeit: 30 Tage. Zahlungsvereinbarung per Rechnung
vorbehaltlich einer positiven Bonitätsprüfung.

****Anlieferung nur bis Bordsteinkante****
Bitte beachten Sie, dass Sie eine bauseitige Abladehilfe (Stapler/Kran)
benötigen!
TEXT,
        'balardo-hybrid' => <<<'TEXT'
BALARDO hybrid:
Das sichere System mit stufenlos mehrdimensionaler Verstellbarkeit

MIT "ALLGEMEINEM BAUAUFSICHTLICHEM PRÜFZEUGNIS" und "GEPRÜFTER
GLASTYPENSTATIK" für ein Höchstmaß an Sicherheit.

Hinweis: Das Angebot zu diesen Systembestandteilen beinhaltet KEIN Glas,
sofern nicht separat ausgewiesen, sowie keine Befestigungsmittel (Dübel)
und keine Montage.
Im Auftragsfall sind ggf. Zeichnungen mit allen notwendigen Maßen der
Bestellung beizulegen.
Unsere Glasdicken gem. Angebot sind Empfehlungen und bauseits gem.
unserer Typenstatik bzw. Einsatz- u. Bemessungstabelle in Abhängigkeit
Ihrer Einbausituation (Glasmaße, Wind-, Holm-, Flächenlast) zu prüfen!

Hinweis zur Oberfläche:
Bei sämtlichen eloxierten bzw. beschichteten Oberflächen kann es
produktionsbedingt zu Farbunterschieden kommen. Diese sind technisch
nicht vermeidbar und stellen somit auch keinen Reklamationsgrund dar.

Bei Änderungen in Menge und / oder Format behalten wir uns eine
Preiskorrektur vor. Das Angebot gilt nur bei Übermittlung des
Gesamtauftrages.
Angebots- / Preisgültigkeit: 30 Tage. Zahlungsvereinbarung per Rechnung
vorbehaltlich einer positiven Bonitätsprüfung.

****Anlieferung nur bis Bordsteinkante****
TEXT,
        'balardo-hybrid-hd' => <<<'TEXT'
BALARDO hybrid hd:
Das sichere System mit stufenlos mehrdimensionaler Verstellbarkeit

Hinweis: Das Angebot zu diesen Systembestandteilen beinhaltet KEIN Glas,
sofern nicht separat ausgewiesen, sowie keine Befestigungsmittel (Dübel)
und keine Montage.
Im Auftragsfall sind ggf. Zeichnungen mit allen notwendigen Maßen der
Bestellung beizulegen.
Unsere Glasdicken gem. Angebot sind Empfehlungen und bauseits gem.
unserer Typenstatik bzw. Einsatz- u. Bemessungstabelle in Abhängigkeit
Ihrer Einbausituation (Glasmaße, Wind-, Holm-, Flächenlast) zu prüfen!

Hinweis zur Oberfläche:
Bei sämtlichen eloxierten bzw. beschichteten Oberflächen kann es
produktionsbedingt zu Farbunterschieden kommen. Diese sind technisch
nicht vermeidbar und stellen somit auch keinen Reklamationsgrund dar.

Bei Änderungen in Menge und / oder Format behalten wir uns eine
Preiskorrektur vor. Das Angebot gilt nur bei Übermittlung des
Gesamtauftrages.
Angebots- / Preisgültigkeit: 30 Tage. Zahlungsvereinbarung per Rechnung
vorbehaltlich einer positiven Bonitätsprüfung.

****Anlieferung nur bis Bordsteinkante****
Bitte beachten Sie, dass Sie eine bauseitige Abladehilfe (Stapler/Kran)
benötigen!
TEXT,
        'balardo-hybrid-lite' => <<<'TEXT'
BALARDO hybrid lite:
Das sichere System mit stufenlos mehrdimensionaler Verstellbarkeit

Hinweis: Das Angebot zu diesen Systembestandteilen beinhaltet KEIN Glas,
sofern nicht separat ausgewiesen, sowie keine Befestigungsmittel (Dübel)
und keine Montage.
Im Auftragsfall sind ggf. Zeichnungen mit allen notwendigen Maßen der
Bestellung beizulegen.
Unsere Glasdicken gem. Angebot sind Empfehlungen und bauseits gem.
unserer Typenstatik bzw. Einsatz- u. Bemessungstabelle in Abhängigkeit
Ihrer Einbausituation (Glasmaße, Wind-, Holm-, Flächenlast) zu prüfen!

Hinweis zur Oberfläche:
Bei sämtlichen eloxierten bzw. beschichteten Oberflächen kann es
produktionsbedingt zu Farbunterschieden kommen. Diese sind technisch
nicht vermeidbar und stellen somit auch keinen Reklamationsgrund dar.

Bei Änderungen in Menge und / oder Format behalten wir uns eine
Preiskorrektur vor. Das Angebot gilt nur bei Übermittlung des
Gesamtauftrages.
Angebots- / Preisgültigkeit: 30 Tage. Zahlungsvereinbarung per Rechnung
vorbehaltlich einer positiven Bonitätsprüfung.

****Anlieferung nur bis Bordsteinkante****
Bitte beachten Sie, dass Sie eine bauseitige Abladehilfe (Stapler/Kran)
benötigen!
TEXT,
    ];

    public function run(): void
    {
        $this->command?->info('Seeding General Categories and Systems with ALL locales...');

        $categoriesWithSystems = [
            [
                'category' => [
                    'slug' => 'glass-railing',
                    'name' => 'Glasgeländer',
                    'sort' => 10,
                    'translations' => [
                        'de' => ['name' => 'Glasgeländer', 'description' => 'Glasgeländersysteme'],
                        'en' => ['name' => 'Glass Railing', 'description' => 'Glass Railing Systems'],
                        'cs' => ['name' => 'Skleněné zábradlí', 'description' => 'Systémy skleněného zábradlí'],
                        'fr' => ['name' => 'Garde-corps en verre', 'description' => 'Systèmes de garde-corps en verre'],
                        'it' => ['name' => 'Parapetto in vetro', 'description' => 'Sistemi di parapetti in vetro'],
                        'ka' => ['name' => 'შუშის მოაჯირი', 'description' => 'შუშის მოაჯირის სისტემები'],
                        'ro' => ['name' => 'Balustradă de sticlă', 'description' => 'Sisteme de balustradă de sticlă'],
                        'bg' => ['name' => 'Стъклена парапетна ограда', 'description' => 'Системи за стъклени парапети'],
                        'pl' => ['name' => 'Barierka szklana', 'description' => 'Systemy barierek szklanych'],
                        'ru' => ['name' => 'Стеклянные ограждения', 'description' => 'Системы стеклянных ограждений'],
                    ],
                ],
                'systems' => [
                    array_merge($this->createSimpleSystem('balardo-hybrid-lite', 'Balardo Hybrid Lite', 10), ['image_path' => '/images/glass-railing/balardo-hybrid-lite/balardo-hybrid-lite.png']),
                    array_merge($this->createSimpleSystem('balardo-hybrid', 'Balardo Hybrid', 20), ['image_path' => '/images/glass-railing/balardo-hybrid/balardo-hybrid.png']),
                    array_merge($this->createSimpleSystem('balardo-hybrid-hd', 'Balardo Hybrid HD', 30), ['image_path' => '/images/glass-railing/balardo-hybrid-hd/balardo-hybrid-hd.png']),
                    array_merge($this->createSimpleSystem('balardo-core', 'Balardo Core', 40), ['image_path' => '/images/glass-railing/balardo-core/balardo-core.png']),
                    array_merge($this->createSimpleSystem('balardo-core-hd', 'Balardo Core HD', 50), ['image_path' => '/images/glass-railing/balardo-core-hd/balardo-core-hd.png']),
                    array_merge($this->createSimpleSystem('balardo-steel', 'Balardo Steel', 60), ['image_path' => '/images/glass-railing/balardo-steel/balardo-steel.png']),
                ],
            ],
            [
                'category' => [
                    'slug' => 'aluminum-railing',
                    'name' => 'Aluminiumgeländer',
                    'sort' => 20,
                    'translations' => [
                        'de' => ['name' => 'Aluminiumgeländer', 'description' => 'Aluminiumgeländersysteme'],
                        'en' => ['name' => 'Aluminium Railing', 'description' => 'Aluminium Railing Systems'],
                        'cs' => ['name' => 'Hliníkové zábradlí', 'description' => 'Systémy hliníkového zábradlí'],
                        'fr' => ['name' => 'Garde-corps en aluminium', 'description' => 'Systèmes de garde-corps en aluminium'],
                        'it' => ['name' => 'Parapetto in alluminio', 'description' => 'Sistemi di parapetti in alluminio'],
                        'ka' => ['name' => 'ალუმინის მოაჯირი', 'description' => 'ალუმინის მოაჯირის სისტემები'],
                        'ro' => ['name' => 'Balustradă din aluminiu', 'description' => 'Sisteme de balustradă din aluminiu'],
                        'pl' => ['name' => 'Barierka aluminiowa', 'description' => 'Systemy barierek aluminiowych'],
                        'bg' => ['name' => 'Алуминиева парапетна ограда', 'description' => 'Системи за алуминиеви парапети'],
                        'ru' => ['name' => 'Алюминиевые ограждения', 'description' => 'Системы алюминиевых ограждений'],
                    ],
                    'image_path' => '/images/aluminum-railing/general-category.png',
                ],
                'systems' => [
                    array_merge($this->createSimpleSystem('baluga-easy', 'Baluga Easy', 10), ['image_path' => '/images/aluminum-railing/baluga-easy/baluga-easy.png']),
                ],
            ],
            [
                'category' => [
                    'slug' => 'french-balcony',
                    'name' => 'Französischer Balkon',
                    'sort' => 30,
                    'translations' => [
                        'de' => ['name' => 'Französischer Balkon', 'description' => 'Französische Balkonsysteme'],
                        'en' => ['name' => 'French Balcony', 'description' => 'French Balcony Systems'],
                        'cs' => ['name' => 'Francouzský balkon', 'description' => 'Systémy francouzských balkonů'],
                        'fr' => ['name' => 'Balcon français', 'description' => 'Systèmes de balcon français'],
                        'it' => ['name' => 'Balcone francese', 'description' => 'Sistemi di balconi francesi'],
                        'ka' => ['name' => 'ფრანგული აივანი', 'description' => 'ფრანგული აივნის სისტემები'],
                        'ro' => ['name' => 'Balkon francez', 'description' => 'Sisteme de balcon francez'],
                        'pl' => ['name' => 'Balkon francuski', 'description' => 'Systemy balkonów francuskich'],
                        'bg' => ['name' => 'Френски балкон', 'description' => 'Системи за френски балкони'],
                        'ru' => ['name' => 'Французский балкон', 'description' => 'Системы французских балконов'],
                    ],
                ],
                // Explicitly set null or specific if needed, otherwise it uses the generated one
                'systems' => [
                    array_merge($this->createSimpleSystem('balmero', 'Balmero', 10), ['image_path' => '/images/french-balcony/balmero/balmero.png']),
                ],
            ],
            [
                'category' => [
                    'slug' => 'glass-canopy',
                    'name' => 'Glasvordach',
                    'sort' => 40,
                    'translations' => [
                        'de' => ['name' => 'Glasvordach', 'description' => 'Glasvordachsysteme'],
                        'en' => ['name' => 'Glass Canopy', 'description' => 'Glass Canopy Systems'],
                        'cs' => ['name' => 'Skleněná stříška', 'description' => 'Systémy skleněných stříšek'],
                        'fr' => ['name' => 'Auvent en verre', 'description' => 'Systèmes d\'auvent en verre'],
                        'it' => ['name' => 'Pensilina in vetro', 'description' => 'Sistemi di pensiline in vetro'],
                        'ka' => ['name' => 'შუშის საფარი', 'description' => 'შუშის საფარის სისტემები'],
                        'ro' => ['name' => 'Tocmarie de sticlă', 'description' => 'Sisteme de copertină din sticlă'],
                        'pl' => ['name' => 'Daszek szklany', 'description' => 'Systemy daszków szklanych'],
                        'bg' => ['name' => 'Стъклен навес', 'description' => 'Системи за стъклени навеси'],
                        'ru' => ['name' => 'Стеклянный козырек', 'description' => 'Системи стеклянных козырьkov'],
                    ],
                ],
                'systems' => [
                    [
                        'slug' => 'canopy-cloud-fixn-slide',
                        'name' => 'Canopy Cloud mit Fix\'n Slide',
                        'sort' => 10,
                        'translations' => $this->createTranslationMap('Canopy Cloud mit Fix\'n Slide', [
                            'en' => 'Canopy Cloud with Fix\'n Slide',
                            'cs' => 'Canopy Cloud s Fix\'n Slide',
                            'fr' => 'Canopy Cloud avec Fix\'n Slide',
                            'it' => 'Canopy Cloud con Fix\'n Slide',
                            'ka' => 'Canopy Cloud Fix\'n Slide-ით',
                            'ro' => 'Canopy Cloud cu Fix\'n Slide',
                            'bg' => 'Canopy Cloud с Fix\'n Slide',
                            'pl' => 'Canopy Cloud z Fix\'n Slide',
                            'ru' => 'Canopy Cloud с Fix\'n Slide',
                        ]),
                        'image_path' => '/images/glass-canopy/canopy-cloud-fixn-slide/canopy-cloud-fixn-slide.png',
                    ],
                    [
                        'slug' => 'canopy-cloud-individuell',
                        'name' => 'Canopy Cloud Individuell',
                        'sort' => 20,
                        'translations' => $this->createTranslationMap('Canopy Cloud individuell ohne Glas', [
                            'en' => 'Canopy Cloud individual without glass',
                            'cs' => 'Canopy Cloud individuální bez skla',
                            'fr' => 'Canopy Cloud individuel sans verre',
                            'it' => 'Canopy Cloud individuale senza vetro',
                            'ka' => 'Canopy Cloud ინდივიდუალური შუშის გარეშე',
                            'ro' => 'Canopy Cloud individual fără sticlă',
                            'bg' => 'Canopy Cloud индивидуален без стъкло',
                            'pl' => 'Canopy Cloud indywidualny bez szkła',
                            'ru' => 'Canopy Cloud индивидуальный без стекла',
                        ]),
                        'image_path' => '/images/glass-canopy/canopy-cloud-individuell/canopy-cloud-individuell.png',
                    ],
                    [
                        'slug' => 'canopy-cloud-ohne-glas',
                        'name' => 'Canopy Cloud ohne Glas',
                        'sort' => 30,
                        'translations' => $this->createTranslationMap('Canopy Cloud ohne Glas', [
                            'en' => 'Canopy Cloud without glass',
                            'cs' => 'Canopy Cloud bez skla',
                            'fr' => 'Canopy Cloud sans verre',
                            'it' => 'Canopy Cloud senza vetro',
                            'ka' => 'Canopy Cloud შუშის გარეშე',
                            'ro' => 'Canopy Cloud fără sticlă',
                            'bg' => 'Canopy Cloud без стъкло',
                            'pl' => 'Canopy Cloud bez szkła',
                            'ru' => 'Canopy Cloud без стекла',
                        ]),
                        'image_path' => '/images/glass-canopy/canopy-cloud-ohne-glas/canopy-cloud-ohne-glas.png',
                    ],
                ],
            ],
            [
                'category' => [
                    'slug' => 'point-holders',
                    'name' => 'Punkthalter',
                    'sort' => 50,
                    'translations' => [
                        'de' => ['name' => 'Punkthalter', 'description' => 'Punkthaltersysteme'],
                        'en' => ['name' => 'Point Fittings', 'description' => 'Point Fitting Systems'],
                        'cs' => ['name' => 'Bodové úchyty', 'description' => 'Systémy bodových úchytů'],
                        'fr' => ['name' => 'Fixations ponctuelles', 'description' => 'Systèmes de fixations ponctuelles'],
                        'it' => ['name' => 'Fissaggi puntuali', 'description' => 'Sistemi di fissaggi puntuali'],
                        'ka' => ['name' => 'წერტილოვანი სამაგრები', 'description' => 'წერტილოვანი სამაგრების სისტემები'],
                        'ro' => ['name' => 'Fitinguri punctuale', 'description' => 'Sisteme de fitinguri punctuale'],
                        'pl' => ['name' => 'Okucia punktowe', 'description' => 'Systemy okuć punktowych'],
                        'bg' => ['name' => 'Точкови фитинги', 'description' => 'Системи за точкови фитинги'],
                        'ru' => ['name' => 'Точечные крепления', 'description' => 'Системы точечных креплений'],
                    ],
                    'image_path' => '/images/point-holders/general-category.png',
                ],
                'systems' => [
                    array_merge($this->createSimpleSystem('punkthalter', 'Punkthalter', 10), ['image_path' => '/images/point-holders/punkthalter/punkthalter.png']),
                ],
            ],
        ];

        foreach ($categoriesWithSystems as $data) {
            $category = $this->seedCategory($data['category']);
            $this->seedSystems($category, $data['systems']);
        }

        $this->command?->info('✓ Catalog seeding complete with ALL 10 locales!');
    }

    private function createSimpleSystem(string $slug, string $name, int $sort): array
    {
        $translations = [];
        foreach (self::LOCALES as $locale) {
            $translations[$locale] = ['name' => $name, 'description' => "{$name} System"];
        }

        if (isset(self::SYSTEM_OFFER_TEXTS[$slug])) {
            $translations['de']['offer_text'] = self::SYSTEM_OFFER_TEXTS[$slug];
        }

        return [
            'slug' => $slug,
            'name' => $name,
            'sort' => $sort,
            'translations' => $translations,
        ];
    }

    private function createTranslationMap(string $name, array $overrides = []): array
    {
        $translations = [];
        foreach (self::LOCALES as $locale) {
            $val = $overrides[$locale] ?? $name;
            $translations[$locale] = ['name' => $val, 'description' => "{$val} System"];
        }

        return $translations;
    }

    private function seedCategory(array $categoryData): Category
    {
        $baseTranslations = $categoryData['translations']['de'];
        $fullTranslations = [];
        foreach (self::LOCALES as $locale) {
            $fullTranslations[$locale] = $categoryData['translations'][$locale] ?? $baseTranslations;
        }

        // Use custom image path if provided, otherwise fallback to slug-based default
        $imagePath = $categoryData['image_path'] ?? "/images/{$categoryData['slug']}/general-category.png";

        $category = Category::firstOrNew(['slug' => $categoryData['slug']]);
        $category->fill([
            'slug' => $categoryData['slug'],
            'name' => $categoryData['name'],
            'type' => CategoryType::GeneralCategory,
            'sort' => $categoryData['sort'],
            'active' => true,
            'image_path' => $imagePath,
            'translations' => $fullTranslations,
        ]);
        $category->save();

        $this->command?->info("  ✓ Category: {$categoryData['name']} (image: {$imagePath})");

        return $category;
    }

    private function seedSystems(Category $category, array $systems): void
    {
        foreach ($systems as $systemData) {
            $baseTranslations = $systemData['translations']['de'];
            $fullTranslations = [];
            foreach (self::LOCALES as $locale) {
                $fullTranslations[$locale] = $systemData['translations'][$locale] ?? $baseTranslations;
            }

            $system = Collection::firstOrNew(['slug' => $systemData['slug']]);
            $system->fill([
                'slug' => $systemData['slug'],
                'name' => $systemData['name'],
                'type' => CollectionType::System,
                'category_id' => $category->id,
                'sort' => $systemData['sort'],
                'active' => true,
                'image_path' => $systemData['image_path'] ?? null,
                'translations' => $fullTranslations,
            ]);
            $system->save();

            $this->command?->info("    ✓ System: {$systemData['name']}");
        }
    }
}
