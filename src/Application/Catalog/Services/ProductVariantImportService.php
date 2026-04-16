<?php

declare(strict_types=1);

namespace Src\Application\Catalog\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Src\Application\Pricing\Services\PricingService;
use Src\Domain\Catalog\Entities\Category;
use Src\Domain\Catalog\Entities\Collection;
use Src\Domain\Catalog\Enums\CategoryType;
use Src\Domain\Catalog\Enums\ProductType;
use Src\Domain\Catalog\Repositories\AttributeRepositoryInterface;
use Src\Domain\Catalog\Repositories\CategoryRepositoryInterface;
use Src\Domain\Catalog\Repositories\ProductRepositoryInterface;
use Src\Domain\Catalog\Repositories\ProductVariantRepositoryInterface;
use Src\Domain\Catalog\Repositories\UnitOfMeasureRepositoryInterface;
use Src\Infrastructure\Catalog\Services\XlsxParserService;

/**
 * Coordinates product variant import from XLSX files.
 */
final class ProductVariantImportService
{
    private const SKIP_ATTRIBUTE_KEYS = [
        'category_code',
        'category_label',
        'product_description',
        'product_variant_description',
        'name',
        'product_name', // Added to skip list for attributes
        'article_number',
        'price',
        'unit',
        'image',
        // 'profile_type', // Re-enabled as attribute per user request
    ];

    // Keys to ignore when generating variant name dynamically
    private const SKIP_NAMING_KEYS = [
        'product_name',
        'name',
        'article_number',
        'sku',
        'price',
        'product_description',
        'description',
        'unit',
        'image',
        'category_code',
        'category_label',
        'price_per_piece',
        'price_per_meter',
    ];

    // Priority order for attributes in variant name generation
    private const ATTRIBUTE_NAMING_ORDER = [
        'profile_type',
        'model',
        'type',
        'delivery_length',
        'width',
        'height',
        'depth',
        'diameter',
        'dimensions',
        'glass_thickness',
        'material',
        'surface_finish',
        'color',
        'connection',
        'connection_type',
        'mounting',
        'flange',
        'glass_gap',
        'glass_overhang',
    ];

    private const FILTERABLE_ATTRIBUTES = [
        'surface_finish',
        'delivery_length',
        'glass_thickness',
        'material',
        'connection',
        'profile_type',
    ];

    public function __construct(
        private readonly XlsxParserService $xlsxParser,
        private readonly CategoryRepositoryInterface $categoryRepository,
        private readonly ProductRepositoryInterface $productRepository,
        private readonly ProductVariantRepositoryInterface $variantRepository,
        private readonly AttributeRepositoryInterface $attributeRepository,
        private readonly UnitOfMeasureRepositoryInterface $uomRepository,
        private readonly PricingService $pricingService,
    ) {}

    /**
     * Import variants from a single XLSX file.
     *
     * @return array{products: int, variants: int, attributes: int, skipped: int}
     */
    public function importFromFile(
        string $filePath,
        Collection $systemCollection,
        ?Category $componentCategory = null
    ): array {
        Log::info("Importing from file: {$filePath}");

        // Ensure default price list exists
        $defaultPL = $this->pricingService->ensureDefaultPriceList();

        $data = $this->xlsxParser->parseFile($filePath);
        $rows = $data['rows'];

        if (empty($rows)) {
            Log::warning("No data rows found in {$filePath}");

            return ['products' => 0, 'variants' => 0, 'attributes' => 0, 'skipped' => 0];
        }

        $stats = [
            'products' => 0,
            'variants' => 0,
            'attributes' => 0,
            'skipped' => 0,
        ];

        // If no component category provided, extract from filename
        if ($componentCategory === null) {
            $componentCategory = $this->extractComponentCategoryFromFilename(
                basename($filePath),
                $systemCollection
            );
        }

        foreach ($rows as $index => $row) {
            try {
                $result = $this->processRow($row, $systemCollection, $componentCategory, $defaultPL->id);
                $stats['products'] += $result['product_created'] ? 1 : 0;
                $stats['variants'] += $result['variant_created'] ? 1 : 0;
                $stats['attributes'] += $result['attributes_created'];
            } catch (\Exception $e) {
                Log::error('Error processing row '.($index + 1).': '.$e->getMessage());
                $stats['skipped']++;
            }
        }

        return $stats;
    }

    /**
     * Process a single row from XLSX.
     *
     * @return array{product_created: bool, variant_created: bool, attributes_created: int}
     */
    private function processRow(array $row, Collection $systemCollection, Category $componentCategory, int $priceListId): array
    {
        // Determine Product Key
        // 1. Check for specific 'product_name' column (used for Cleverfix etc.)
        // 2. Fallback to 'profile_type' (prefixed with category)
        // 3. Fallback to category name
        $rawProductName = $row['product_name'] ?? null;
        $rawProfileType = $row['profile_type'] ?? null;

        if ($rawProductName) {
            $productKey = $rawProductName;
        } elseif (! empty($row['product_description']) && strlen($row['product_description']) < 60) {
            // Use description as product name if specific product name is missing and description is short (e.g. "Click'n Fix...")
            $productKey = $row['product_description'];
        } elseif ($rawProfileType) {
            $productKey = $componentCategory->name.' - '.$rawProfileType;
        } else {
            $productKey = $componentCategory->name;
        }

        if (empty($productKey)) {
            throw new \InvalidArgumentException('Missing product key (profile_type or category name)');
        }

        // Find or create Product
        $product = $this->findOrCreateProduct($productKey, $systemCollection, $componentCategory);
        $productCreated = $product->wasRecentlyCreated;

        // Extract SKU
        $sku = $this->normalizeSku($row['article_number'] ?? '');
        if (empty($sku)) {
            throw new \InvalidArgumentException('Missing SKU (article_number)');
        }

        // Extract UOM
        $uomCode = $this->normalizeUnitCode($row['unit'] ?? 'stk');
        $uom = $this->uomRepository->findOrCreate($uomCode, [
            'code' => $uomCode,
            'symbol' => $uomCode,
            'active' => true,
        ]);

        // Find or create Variant (unique per SKU + PRODUCT now)
        $variant = $this->variantRepository->findOrCreate(
            [
                'sku' => $sku,
                'collection_id' => $systemCollection->id,
                'product_id' => $product->id, // Scoped to Product to allow contextual variants
            ],
            [
                'product_id' => $product->id,
                'collection_id' => $systemCollection->id,
                'sku' => $sku,
                'sku' => $sku,
                'slug' => Str::slug($product->name.'-'.$sku),
                'name' => $this->generateVariantName($row, $product->name),
                'uom_id' => $uom->id,
                'active' => true,
                'sort' => 0,
            ]
        );

        // Ensure name is updated if logic changed
        if (! $variant->wasRecentlyCreated) {
            $variant->update(['name' => $this->generateVariantName($row, $product->name)]);
        }

        $variantCreated = $variant->wasRecentlyCreated;

        // Collision logic removed as we now support duplicate SKUs across products

        // Process attributes
        $attributesCreated = $this->processAttributes($variant, $row, $componentCategory, $priceListId);

        return [
            'product_created' => $productCreated,
            'variant_created' => $variantCreated,
            'attributes_created' => $attributesCreated,
        ];
    }

    /**
     * Find or create a Product.
     */
    private function findOrCreateProduct(
        string $productKey,
        Collection $systemCollection,
        Category $componentCategory
    ): mixed {
        $productName = ucfirst(str_replace(['-', '_'], ' ', $productKey));
        $slug = Str::slug($productKey);

        $product = $this->productRepository->findOrCreate(
            [
                'slug' => $slug,
                'collection_id' => $systemCollection->id,
            ],
            [
                'name' => $productName,
                'slug' => $slug,
                'collection_id' => $systemCollection->id,
                'product_type' => ProductType::Component,
                'active' => true,
            ]
        );

        // Always link to component category (syncWithoutDetaching won't duplicate)
        $product->categories()->syncWithoutDetaching([
            $componentCategory->id => ['is_primary' => true],
        ]);

        return $product;
    }

    private const ATTRIBUTE_TRANSLATIONS = [
        'delivery_length' => [
            'de' => 'Lieferlänge',
            'en' => 'Delivery Length',
            'cs' => 'Dodací délka',
            'fr' => 'Longueur de livraison',
            'it' => 'Lunghezza di consegna',
            'ka' => 'მიწოდების სიგრძე',
            'ro' => 'Lungime livrare',
            'bg' => 'Дължина на доставка',
            'pl' => 'Długość dostawy',
            'ru' => 'Длина поставки',
        ],
        'surface_finish' => [
            'de' => 'Oberfläche',
            'en' => 'Surface Finish',
            'cs' => 'Povrchová úprava',
            'fr' => 'Finition de surface',
            'it' => 'Finitura superficiale',
            'ka' => 'ზედაპირის დამუშავება',
            'ro' => 'Finisaj suprafață',
            'bg' => 'Повърхностна обработка',
            'pl' => 'Wykończenie powierzchni',
            'ru' => 'Отделка поверхности',
        ],
        'profile_type' => [
            'de' => 'Profiltyp',
            'en' => 'Profile Type',
            'cs' => 'Typ profilu',
            'fr' => 'Type de profil',
            'it' => 'Tipo di profilo',
            'ka' => 'პროფილის ტიპი',
            'ro' => 'Tip profil',
            'bg' => 'Тип профил',
            'pl' => 'Typ profilu',
            'ru' => 'Тип профиля',
        ],
        'glass_thickness' => [
            'de' => 'Glasstärke',
            'en' => 'Glass Thickness',
            'cs' => 'Tloušťka skla',
            'fr' => 'Épaisseur du verre',
            'it' => 'Spessore vetro',
            'ka' => 'შუშის სისქე',
            'ro' => 'Grosime sticlă',
            'bg' => 'Дебелина на стъклото',
            'pl' => 'Grubość szkła',
            'ru' => 'Толщина стекла',
        ],
        'material' => [
            'de' => 'Material',
            'en' => 'Material',
            'cs' => 'Materiál',
            'fr' => 'Matériau',
            'it' => 'Materiale',
            'ka' => 'მასალა',
            'ro' => 'Material',
            'bg' => 'Материал',
            'pl' => 'Materiał',
            'ru' => 'Материал',
        ],
        'mounting' => [
            'de' => 'Montage',
            'en' => 'Mounting',
            'cs' => 'Montáž',
            'fr' => 'Montage',
            'it' => 'Montaggio',
            'ka' => 'მონტაჟი',
            'ro' => 'Montaj',
            'bg' => 'Монтаж',
            'pl' => 'Montaż',
            'ru' => 'Монтаж',
        ],
        'height' => [
            'de' => 'Höhe',
            'en' => 'Height',
            'cs' => 'Výška',
            'fr' => 'Hauteur',
            'it' => 'Altezza',
            'ka' => 'სიმაღლე',
            'ro' => 'Înălțime',
            'bg' => 'Височина',
            'pl' => 'Wysokość',
            'ru' => 'Высота',
        ],
        'width' => [
            'de' => 'Breite',
            'en' => 'Width',
            'cs' => 'Šířka',
            'fr' => 'Largeur',
            'it' => 'Larghezza',
            'ka' => 'სიგანე',
            'ro' => 'Lățime',
            'bg' => 'Ширина',
            'pl' => 'Szerokość',
            'ru' => 'Ширина',
        ],
        'depth' => [
            'de' => 'Tiefe',
            'en' => 'Depth',
            'cs' => 'Hloubka',
            'fr' => 'Profondeur',
            'it' => 'Profondità',
            'ka' => 'სიღრმე',
            'ro' => 'Adâncime',
            'bg' => 'Дълбочина',
            'pl' => 'Głębokość',
            'ru' => 'Глубина',
        ],
        'diameter' => [
            'de' => 'Durchmesser',
            'en' => 'Diameter',
            'cs' => 'Průměr',
            'fr' => 'Diamètre',
            'it' => 'Diametro',
            'ka' => 'დიამეტრი',
            'ro' => 'Diametru',
            'bg' => 'Диаметър',
            'pl' => 'Średnica',
            'ru' => 'Диаметр',
        ],
        'connection' => [
            'de' => 'Anbindung',
            'en' => 'Connection',
            'cs' => 'Připojení',
            'fr' => 'Connexion',
            'it' => 'Connessione',
            'ka' => 'კავშირი',
            'ro' => 'Conexiune',
            'bg' => 'Връзка',
            'pl' => 'Połączenie',
            'ru' => 'Соединение',
        ],
        'connection_type' => [
            'de' => 'Anbindung',
            'en' => 'Connection Type',
            'cs' => 'Typ připojení',
            'fr' => 'Type de connexion',
            'it' => 'Tipo di connessione',
            'ka' => 'კავშირის ტიპი',
            'ro' => 'Tip conexiune',
            'bg' => 'Тип връзка',
            'pl' => 'Typ połączenia',
            'ru' => 'Тип соединения',
        ],
        'flange' => [
            'de' => 'Blende', 'en' => 'Flange', 'cs' => 'Příruba', 'fr' => 'Bride', 'it' => 'Flangia', 'ka' => 'ფლანგა', 'ro' => 'Flanșă', 'bg' => 'Фланец', 'pl' => 'Kołnierz', 'ru' => 'Фланец',
        ],
        'glass_gap' => [
            'de' => 'Glasfuge', 'en' => 'Glass Gap', 'cs' => 'Skleněná mezera', 'fr' => 'Espace vitré', 'it' => 'Fuga vetro', 'ka' => 'შუშის უფსკრული', 'ro' => 'Rost sticlă', 'bg' => 'Стъклена фуга', 'pl' => 'Szczelina szklana', 'ru' => 'Зазор стекла',
        ],
        'glass_overhang' => [
            'de' => 'Glasüberstand', 'en' => 'Glass Overhang', 'cs' => 'Přesah skla', 'fr' => 'Débord de verre', 'it' => 'Sporgenza vetro', 'ka' => 'შუშის გადახურვა', 'ro' => 'Consolă sticlă', 'bg' => 'Стъклен надвес', 'pl' => 'Nawis szkła', 'ru' => 'Свес стекла',
        ],
        'middle_post' => [
            'de' => 'Mittelpfosten', 'en' => 'Middle Post', 'cs' => 'Středový sloupek', 'fr' => 'Poteau central', 'it' => 'Montante centrale', 'ka' => 'შუა ბოძი', 'ro' => 'Stâlp mijloc', 'bg' => 'Среден стълб', 'pl' => 'Słupek środkowy', 'ru' => 'Средняя стойка',
        ],
        'angle' => [
            'de' => 'Winkel', 'en' => 'Angle', 'cs' => 'Úhel', 'fr' => 'Angle', 'it' => 'Angolo', 'ka' => 'კუთხე', 'ro' => 'Unghi', 'bg' => 'Ъгъл', 'pl' => 'Kąt', 'ru' => 'Угол',
        ],
        'quantity' => [
            'de' => 'Menge', 'en' => 'Quantity', 'cs' => 'Množství', 'fr' => 'Quantité', 'it' => 'Quantità', 'ka' => 'რაოდენობა', 'ro' => 'Cantitate', 'bg' => 'Количество', 'pl' => 'Ilość', 'ru' => 'Количество',
        ],
        'delivery_quantity' => [
            'de' => 'Liefermenge', 'en' => 'Delivery Quantity', 'cs' => 'Dodací množství', 'fr' => 'Quantité de livraison', 'it' => 'Quantità di consegna', 'ka' => 'მიწოდების რაოდენობა', 'ro' => 'Cantitate livrare', 'bg' => 'Количество на доставка', 'pl' => 'Ilość dostawy', 'ru' => 'Количество поставки',
        ],
        'dimensions' => [
            'de' => 'Abmessungen', 'en' => 'Dimensions', 'cs' => 'Rozměry', 'fr' => 'Dimensions', 'it' => 'Dimensioni', 'ka' => 'ზომები', 'ro' => 'Dimensiuni', 'bg' => 'Размери', 'pl' => 'Wymiary', 'ru' => 'Размеры',
        ],

    ];

    /**
     * Process attributes from row data.
     */
    private function processAttributes(mixed $variant, array $row, Category $componentCategory, int $priceListId): int
    {
        $attributesCreated = 0;

        foreach ($row as $key => $value) {
            // Handle Price
            if ($key === 'price_per_piece' || $key === 'price') {
                $value = trim((string) $value);
                if ($value === '' || $value === '-') {
                    continue;
                }

                // Parse amount
                $amount = (float) str_replace([',', ' '], ['.', ''], $value);

                $this->pricingService->storePrice(
                    $priceListId,
                    $variant->id,
                    $amount,
                    $variant->uom_id
                );

                continue;
            }

            if (! is_string($key) || in_array($key, self::SKIP_ATTRIBUTE_KEYS, true)) {
                continue;
            }

            $value = trim((string) $value);
            if (empty($value) || $value === '-') {
                continue;
            }

            // Create or find attribute
            $attribute = $this->attributeRepository->findByCode($key);
            if ($attribute === null) {
                $attribute = $this->attributeRepository->create([
                    'code' => $key,
                    'name' => $this->getAttributeDisplayName($key),
                    'type' => 'string',
                    'filterable' => in_array($key, self::FILTERABLE_ATTRIBUTES, true),
                    'active' => true,
                ]);
                $attributesCreated++;

                // Prepare translations
                $translations = [];
                if (isset(self::ATTRIBUTE_TRANSLATIONS[$key])) {
                    $map = self::ATTRIBUTE_TRANSLATIONS[$key];
                    foreach ($map as $locale => $name) {
                        $translations[$locale] = ['name' => $name];
                    }
                } else {
                    // Default fallback
                    $translations['de'] = ['name' => $this->getAttributeDisplayName($key)];
                    $translations['en'] = ['name' => ucfirst(str_replace('_', ' ', $key))];
                    // Propagate EN to others if strict completeness needed,
                    // but usually falling back to EN in frontend/backend logic is handled.
                    // For now, let's keep it minimal for unknowns.
                }

                // Add translations
                $this->attributeRepository->updateTranslations($attribute->id, $translations);
            }

            // Create or find attribute option
            $option = $this->attributeRepository->findOrCreateOption($attribute->id, $value);

            // Link variant to attribute option
            $this->attributeRepository->linkVariantToOption($variant->id, $option->id);
        }

        return $attributesCreated;
    }

    private const COMPONENT_TRANSLATIONS = [
        'support-profile' => [
            'de' => ['name' => 'Tragprofil', 'description' => 'Tragprofile für Glasgeländer'],
            'en' => ['name' => 'Support Profile', 'description' => 'Support profiles for glass railings'],
            'cs' => ['name' => 'Nosný profil', 'description' => 'Nosné profily pro skleněná zábradlí'],
            'fr' => ['name' => 'Profil de support', 'description' => 'Profils de support pour garde-corps en verre'],
            'it' => ['name' => 'Profilo di supporto', 'description' => 'Profili di supporto per parapetti in vetro'],
            'ka' => ['name' => 'საყრდენი პროფილი', 'description' => 'საყრდენი პროფილები მინის მოაჯირებისთვის'],
            'ro' => ['name' => 'Profil de susținere', 'description' => 'Profile de susținere pentru balustrade din sticlă'],
            'bg' => ['name' => 'Носещ профил', 'description' => 'Носещи профили за стъклени парапети'],
            'pl' => ['name' => 'Profil nośny', 'description' => 'Profile nośne do balustrad szklanych'],
            'ru' => ['name' => 'Несущий профиль', 'description' => 'Несущие профили для стеклянных ограждений'],
        ],
        'handrail' => [
            'de' => ['name' => 'Handlauf', 'description' => 'Handläufe für Glasgeländer'],
            'en' => ['name' => 'Handrail', 'description' => 'Handrails for glass railings'],
            'cs' => ['name' => 'Madlo', 'description' => 'Madla pro skleněná zábradlí'],
            'fr' => ['name' => 'Main courante', 'description' => 'Mains courantes pour garde-corps en verre'],
            'it' => ['name' => 'Corrimano', 'description' => 'Corrimano per parapetti in vetro'],
            'ka' => ['name' => 'მოაჯირი', 'description' => 'მოაჯირები მინის მოაჯირებისთვის'],
            'ro' => ['name' => 'Mână curentă', 'description' => 'Mâini curente pentru balustrade din sticlă'],
            'bg' => ['name' => 'Парапет', 'description' => 'Парапети за стъклени прегради'],
            'pl' => ['name' => 'Poręcz', 'description' => 'Poręcze do balustrad szklanych'],
            'ru' => ['name' => 'Поручень', 'description' => 'Поручни для стеклянных ограждений'],
        ],
        'cover-profile' => [
            'de' => ['name' => 'Abdeckprofil', 'description' => 'Abdeckprofile für Glasgeländer'],
            'en' => ['name' => 'Cover Profile', 'description' => 'Cover profiles for glass railings'],
            'cs' => ['name' => 'Krycí profil', 'description' => 'Krycí profily pro skleněná zábradlí'],
            'fr' => ['name' => 'Profil de couverture', 'description' => 'Profils de couverture pour garde-corps'],
            'it' => ['name' => 'Profilo di copertura', 'description' => 'Profili di copertura per parapetti'],
            'ka' => ['name' => 'დასაფარი პროფილი', 'description' => 'დასაფარი პროფილები მინის მოაჯირებისთვის'],
            'ro' => ['name' => 'Profil capac', 'description' => 'Profile capac pentru balustrade'],
            'bg' => ['name' => 'Покриващ профил', 'description' => 'Покриващи профили за парапети'],
            'pl' => ['name' => 'Profil maskujący', 'description' => 'Profile maskujące do balustrad'],
            'ru' => ['name' => 'Накладной профиль', 'description' => 'Накладные профили для ограждений'],
        ],
        'connection-element' => [
            'de' => ['name' => 'Bauanschlusselement', 'description' => 'Bauanschlusselemente'],
            'en' => ['name' => 'Connection Element', 'description' => 'Building connection elements'],
            'cs' => ['name' => 'Připojovací prvek', 'description' => 'Stavební připojovací prvky'],
            'fr' => ['name' => 'Élément de connexion', 'description' => 'Éléments de connexion au bâtiment'],
            'it' => ['name' => 'Elemento di connessione', 'description' => 'Elementi di connessione all\'edificio'],
            'ka' => ['name' => 'შემაერთებელი ელემენტი', 'description' => 'სამშენებლო შემაერთებელი ელემენტები'],
            'ro' => ['name' => 'Element de conexiune', 'description' => 'Elemente de conexiune la clădire'],
            'bg' => ['name' => 'Свързващ елемент', 'description' => 'Елементи за свързване към сградата'],
            'pl' => ['name' => 'Element połączeniowy', 'description' => 'Elementy połączeniowe do budynku'],
            'ru' => ['name' => 'Соединительный элемент', 'description' => 'Элементы соединения со зданием'],
        ],
        'end-plate' => [
            'de' => ['name' => 'Abschlussblende', 'description' => 'Abschlussblenden'],
            'en' => ['name' => 'End Plate', 'description' => 'End plates'],
            'cs' => ['name' => 'Koncová krytka', 'description' => 'Koncové krytky'],
            'fr' => ['name' => 'Plaque de finition', 'description' => 'Plaques de finition'],
            'it' => ['name' => 'Piastra terminale', 'description' => 'Piastre terminali'],
            'ka' => ['name' => 'ბოლო ფირფიტა', 'description' => 'ბოლო ფირფიტები'],
            'ro' => ['name' => 'Placă de capăt', 'description' => 'Plăci de capăt'],
            'bg' => ['name' => 'Крайна капачка', 'description' => 'Крайni капачки'],
            'pl' => ['name' => 'Zaślepka', 'description' => 'Zaślepki końcowe'],
            'ru' => ['name' => 'Торцевая заглушка', 'description' => 'Торцевые заглушки'],
        ],
        'glass-installation-kit' => [
            'de' => ['name' => 'Montageset für Glas', 'description' => 'Montageset für Glas'],
            'en' => ['name' => 'Glass Installation Kit', 'description' => 'Glass installation kits'],
            'cs' => ['name' => 'Sada pro montáž skla', 'description' => 'Sady pro montáž skla'],
            'fr' => ['name' => 'Kit d\'installation de verre', 'description' => 'Kits d\'installation de verre'],
            'it' => ['name' => 'Kit installazione vetro', 'description' => 'Kit per installazione vetro'],
            'ka' => ['name' => 'მინის სამონტაჟო ნაკრები', 'description' => 'მინის სამონტაჟო ნაკრებები'],
            'ro' => ['name' => 'Kit instalare sticlă', 'description' => 'Kituri de instalare sticlă'],
            'bg' => ['name' => 'Комплект за монтаж на стъкло', 'description' => 'Комплекти за монтаж на стъкло'],
            'pl' => ['name' => 'Zestaw montażowy szkła', 'description' => 'Zestawy montażowe szkła'],
            'ru' => ['name' => 'Комплект установки стекла', 'description' => 'Комплекты установки стекла'],
        ],
        'handrail-accessory' => [
            'de' => ['name' => 'Handlauf Zubehör', 'description' => 'Zubehör für Handläufe'],
            'en' => ['name' => 'Handrail Accessory', 'description' => 'Handrail accessories'],
            'cs' => ['name' => 'Příslušenství madla', 'description' => 'Příslušenství pro madla'],
            'fr' => ['name' => 'Accessoire de main courante', 'description' => 'Accessoires pour mains courantes'],
            'it' => ['name' => 'Accessori per corrimano', 'description' => 'Accessori per corrimano'],
            'ka' => ['name' => 'მოაჯირის აქსესუარები', 'description' => 'აქსესუარები მოაჯირებისთვის'],
            'ro' => ['name' => 'Accesorii mână curentă', 'description' => 'Accesorii pentru mâini curente'],
            'bg' => ['name' => 'Аксесоари за парапет', 'description' => 'Аксесоари за парапети'],
            'pl' => ['name' => 'Akcesoria do poręczy', 'description' => 'Akcesoria do poręczy'],
            'ru' => ['name' => 'Аксессуары для поручней', 'description' => 'Аксессуары для поручней'],
        ],
        'installation-accessory' => [
            'de' => ['name' => 'Montagezubehör', 'description' => 'Montagezubehör'],
            'en' => ['name' => 'Installation Accessory', 'description' => 'Installation accessories'],
            'cs' => ['name' => 'Montážní příslušenství', 'description' => 'Montážní příslušenství'],
            'fr' => ['name' => 'Accessoire de montage', 'description' => 'Accessoires de montage'],
            'it' => ['name' => 'Accessori di montaggio', 'description' => 'Accessori per il montaggio'],
            'ka' => ['name' => 'სამონტაჟო აქსესუარები', 'description' => 'სამონტაჟო აქსესუარები'],
            'ro' => ['name' => 'Accesorii de montaj', 'description' => 'Accesorii de montaj'],
            'bg' => ['name' => 'Монтажни аксесоари', 'description' => 'Монтажни аксесоари'],
            'pl' => ['name' => 'Akcesoria montażowe', 'description' => 'Akcesoria montażowe'],
            'ru' => ['name' => 'Монтажные аксессуары', 'description' => 'Монтажные аксессуары'],
        ],
        'prefabricated-corner' => [
            'de' => ['name' => 'Vorgefertigte Ecke', 'description' => 'Vorgefertigte Ecken'],
            'en' => ['name' => 'Prefabricated Corner', 'description' => 'Prefabricated corners'],
            'cs' => ['name' => 'Prefabrikovaný roh', 'description' => 'Prefabrikované rohy'],
            'fr' => ['name' => 'Coin préfabriqué', 'description' => 'Coins préfabriqués'],
            'it' => ['name' => 'Angolo prefabbricato', 'description' => 'Angoli prefabbricati'],
            'ka' => ['name' => 'მზა კუთხე', 'description' => 'მზა კუთხეები'],
            'ro' => ['name' => 'Colț prefabricat', 'description' => 'Colțuri prefabricate'],
            'bg' => ['name' => 'Сглобен ъгъл', 'description' => 'Сглобени ъгли'],
            'pl' => ['name' => 'Prefabrykowany narożnik', 'description' => 'Prefabrykowane narożniki'],
            'ru' => ['name' => 'Готовый угол', 'description' => 'Готовые углы'],
        ],
        'surface-finish-addon' => [
            'de' => ['name' => 'Oberflächenveredelung', 'description' => 'Oberflächenveredelung'],
            'en' => ['name' => 'Surface Finish Add-on', 'description' => 'Surface finish add-ons'],
            'cs' => ['name' => 'Povrchová úprava', 'description' => 'Povrchové úpravy'],
            'fr' => ['name' => 'Finition de surface', 'description' => 'Finitions de surface'],
            'it' => ['name' => 'Finitura superficiale', 'description' => 'Finiture superficiali'],
            'ka' => ['name' => 'ზედაპირის დამუშავება', 'description' => 'ზედაპირის დამუშავება'],
            'ro' => ['name' => 'Finisaj de suprafață', 'description' => 'Finisaje de suprafață'],
            'bg' => ['name' => 'Повърхностна обработка', 'description' => 'Повърхностни обработки'],
            'pl' => ['name' => 'Wykończenie powierzchni', 'description' => 'Wykończenia powierzchni'],
            'ru' => ['name' => 'Отделка поверхности', 'description' => 'Отделка поверхности'],
        ],
    ];

    /**
     * Extract component category from filename.
     */
    private function extractComponentCategoryFromFilename(string $filename, Collection $systemCollection): Category
    {
        $normalizedFilename = strtolower($filename);
        $componentSlug = null;

        // Try to match against known component slugs first (best match)
        foreach (array_keys(self::COMPONENT_TRANSLATIONS) as $knownSlug) {
            if (str_contains($normalizedFilename, $knownSlug)) {
                $componentSlug = $knownSlug;
                break;
            }
        }

        // Fallback: Remove system prefix and .xlsx extension
        if (! $componentSlug) {
            // Example: "core-support-profile.xlsx" -> "support-profile"
            $systemSlug = $systemCollection->slug;
            $componentSlug = str_replace([$systemSlug.'-', '.xlsx'], '', $filename);
        }

        $componentName = ucfirst(str_replace(['-', '_'], ' ', $componentSlug));

        // Translation mapping for component categories
        $translations = $this->getComponentCategoryTranslations($componentSlug);

        // Find or create component category
        $category = $this->categoryRepository->findBySlug($componentSlug);
        if ($category === null) {
            $category = Category::create([
                'slug' => $componentSlug,
                'name' => $translations['de']['name'] ?? $componentName,
                'type' => CategoryType::ComponentType,
                'active' => true,
                'translations' => $translations,
            ]);
        } else {
            // Update translations if category exists
            $category->update(['translations' => $translations]);
        }

        // Link category to system collection
        $category->componentCollections()->syncWithoutDetaching([$systemCollection->id]);

        return $category;
    }

    /**
     * Get translations for component category names.
     */
    private function getComponentCategoryTranslations(string $slug): array
    {
        // Return translations if found, otherwise generate basic translations
        if (isset(self::COMPONENT_TRANSLATIONS[$slug])) {
            return self::COMPONENT_TRANSLATIONS[$slug];
        }

        // Fallback: generate basic translations from slug
        $name = ucfirst(str_replace(['-', '_'], ' ', $slug));

        return [
            'de' => ['name' => $name],
            'en' => ['name' => $name],
            'cs' => ['name' => $name],
            'fr' => ['name' => $name],
            'it' => ['name' => $name],
            'ka' => ['name' => $name],
            'ro' => ['name' => $name],
            'bg' => ['name' => $name],
            'pl' => ['name' => $name],
            'ru' => ['name' => $name],
        ];
    }

    /**
     * Generate variant name from row data.
     */
    private function generateVariantName(array $row, string $productName): string
    {
        $parts = [];

        // 1. Start with Product Name
        $parts[] = $productName;

        // 2. Identify and sort valid attributes
        $attributes = [];
        foreach ($row as $key => $value) {
            // Skip standard keys and empty values
            if (in_array($key, self::SKIP_NAMING_KEYS) || empty($value) || $value === '-') {
                continue;
            }
            $attributes[$key] = trim((string) $value);
        }

        // Sort attributes based on defined priority
        uksort($attributes, function ($a, $b) {
            $posA = array_search($a, self::ATTRIBUTE_NAMING_ORDER);
            $posB = array_search($b, self::ATTRIBUTE_NAMING_ORDER);

            // If not found in known order, push to end
            $posA = ($posA !== false) ? $posA : 999;
            $posB = ($posB !== false) ? $posB : 999;

            if ($posA === $posB) {
                // If both unknown or same priority, sort alphabetically
                return strcmp($a, $b);
            }

            return $posA - $posB;
        });

        // 3. Append sorted attributes
        foreach ($attributes as $value) {
            $parts[] = $value;
        }

        // If we still have only product name, check if 'name' (explicit variant name) differs and add it
        // This is a last resort fallback if no attributes enriched the name
        if (count($parts) === 1 && ! empty($row['name'])) {
            $variantName = trim($row['name']);
            // Only add if it's not substantially strictly string-contained in product name to avoid redundancy
            // e.g. Product: "Profile", Variant: "Profile ABC" -> "Profile - Profile ABC" is dumb.
            // Ideally we want "Profile - ABC".

            if ($variantName !== $productName) {
                $parts[] = $variantName;
            }
        }

        return implode(' - ', $parts);
    }

    /**
     * Normalize SKU by removing whitespace.
     */
    private function normalizeSku(string $sku): string
    {
        return trim($sku);
    }

    /**
     * Normalize unit code.
     */
    private function normalizeUnitCode(string $unit): string
    {
        $normalized = match (strtolower(trim($unit))) {
            'm', 'meter', 'meters', 'linear meter' => 'm',
            'stk', 'stück', 'piece', 'pieces', 'st', 'stk.' => 'stk',
            've' => 've',
            default => strtolower(trim($unit)),
        };

        return $normalized ?: 'stk';
    }

    /**
     * Get display name for attribute code (default/german).
     */
    private function getAttributeDisplayName(string $code): string
    {
        if (isset(self::ATTRIBUTE_TRANSLATIONS[$code]['de'])) {
            return self::ATTRIBUTE_TRANSLATIONS[$code]['de'];
        }

        return Str::title(str_replace('_', ' ', $code));
    }
}
