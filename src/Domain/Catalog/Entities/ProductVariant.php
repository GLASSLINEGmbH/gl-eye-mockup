<?php

declare(strict_types=1);

namespace Src\Domain\Catalog\Entities;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Collection;

class ProductVariant extends Model
{
    use HasFactory;

    protected static function newFactory()
    {
        return \Src\Domain\Catalog\Factories\ProductVariantFactory::new();
    }

    protected $table = 'product_variants';

    protected $fillable = [
        'product_id',
        'collection_id',
        'sku',
        'slug',
        'name',
        'image_path',
        'uom_id',
        'active',
        'sort',
        // Physical properties
        'length',
        'width',
        'height',
        'weight',
        'model_3d_path',
        'model_3d_metadata',
        'translations',
    ];

    protected function casts(): array
    {
        return [
            'active' => 'boolean',
            'sort' => 'integer',
            'length' => 'decimal:2',
            'width' => 'decimal:2',
            'height' => 'decimal:2',
            'weight' => 'decimal:2',
            'model_3d_metadata' => 'array',
            'translations' => 'array',
        ];
    }

    // Relationships

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function uom(): BelongsTo
    {
        return $this->belongsTo(UnitOfMeasure::class, 'uom_id');
    }

    public function attributeOptions(): BelongsToMany
    {
        return $this->belongsToMany(
            AttributeOption::class,
            'product_variant_attribute_options',
            'product_variant_id',
            'attribute_option_id'
        )->withTimestamps();
    }

    public function images(): MorphMany
    {
        return $this->morphMany(ProductImage::class, 'imageable');
    }

    public function compatibilityRules(): HasMany
    {
        return $this->hasMany(CompatibilityRule::class, 'source_variant_id');
    }

    public function collection(): BelongsTo
    {
        return $this->belongsTo(Collection::class);
    }

    // Business Logic

    public function getSelectedAttributes(): Collection
    {
        return $this->attributeOptions()
            ->with('attribute')
            ->get()
            ->map(function ($option) {
                $name = ! empty($option->attribute->translations)
                    ? collect($option->attribute->translations)->map(fn ($t) => $t['name'] ?? null)->toArray()
                    : ['de' => $option->attribute->name ?? $option->attribute->code, 'en' => $option->attribute->name ?? $option->attribute->code];

                return [
                    'attribute_code' => $option->attribute->code,
                    'attribute_name' => $name,
                    'value' => $option->value,
                    'label' => $option->getLocalizedLabel(),
                    'filterable' => $option->attribute->filterable,
                ];
            });
    }

    public function hasProductAttribute(string $attributeCode): bool
    {
        return $this->attributeOptions()
            ->whereHas('attribute', function ($q) use ($attributeCode) {
                $q->where('code', $attributeCode);
            })
            ->exists();
    }

    public function getProductAttributeValue(string $attributeCode): ?string
    {
        $option = $this->attributeOptions()
            ->whereHas('attribute', function ($q) use ($attributeCode) {
                $q->where('code', $attributeCode);
            })
            ->first();

        return $option?->value;
    }

    public function isCompatibleWith(ProductVariant $other): bool
    {
        //  Check if there's an incompatible rule
        $incompatible = CompatibilityRule::where('source_variant_id', $this->id)
            ->where('target_variant_id', $other->id)
            ->where('type', \Src\Domain\Catalog\Enums\CompatibilityType::Incompatible)
            ->exists();

        return ! $incompatible;
    }

    public function getLocalizedName(?string $locale = null): string
    {
        $locale = $locale ?? app()->getLocale();

        // Try variant-specific translation first
        if (is_array($this->translations) && ! empty($this->translations)) {
            $variantName = $this->translations[$locale]['name']
                ?? $this->translations['de']['name']
                ?? $this->translations['en']['name']
                ?? null;

            if ($variantName) {
                return $variantName;
            }
        }

        // Fall back to variant name or product name
        return $this->name ?? $this->product->getLocalizedName($locale);
    }

    public function getDimensions(): ?array
    {
        if (! $this->length && ! $this->width && ! $this->height) {
            return null;
        }

        return [
            'length' => $this->length,
            'width' => $this->width,
            'height' => $this->height,
            'unit' => 'mm',
        ];
    }

    public function getVolume(): ?float
    {
        if (! $this->length || ! $this->width || ! $this->height) {
            return null;
        }

        return $this->length * $this->width * $this->height;
    }

    // Scopes

    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    public function scopeOfProduct($query, int $productId)
    {
        return $query->where('product_id', $productId);
    }

    public function scopeBySku($query, string $sku)
    {
        return $query->where('sku', $sku);
    }
}
