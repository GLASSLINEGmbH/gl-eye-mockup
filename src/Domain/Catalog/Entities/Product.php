<?php

declare(strict_types=1);

namespace Src\Domain\Catalog\Entities;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Src\Domain\Catalog\Enums\ProductType;

class Product extends Model
{
    use HasFactory;

    protected static function newFactory()
    {
        return \Src\Domain\Catalog\Factories\ProductFactory::new();
    }

    protected $table = 'products';

    protected $fillable = [
        'name',
        'slug',
        'collection_id',
        'sku_prefix',
        'description',
        'product_type',
        'main_image_path',
        'active',
        'featured',
        'translations',
    ];

    protected function casts(): array
    {
        return [
            'product_type' => ProductType::class,
            'active' => 'boolean',
            'featured' => 'boolean',
            'translations' => 'array',
        ];
    }

    // Relationships

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'category_product')
            ->withPivot('is_primary')
            ->withTimestamps();
    }

    public function collections(): BelongsToMany
    {
        return $this->belongsToMany(Collection::class, 'collection_product')
            ->withPivot('featured', 'sort')
            ->withTimestamps();
    }

    public function images(): MorphMany
    {
        return $this->morphMany(ProductImage::class, 'imageable');
    }

    public function compatibilityRules(): HasMany
    {
        return $this->hasMany(CompatibilityRule::class, 'source_product_id');
    }

    public function collection(): BelongsTo
    {
        return $this->belongsTo(Collection::class);
    }

    // Business Logic

    public function activate(): self
    {
        $this->active = true;
        $this->save();

        return $this;
    }

    public function deactivate(): self
    {
        $this->active = false;
        $this->save();

        return $this;
    }

    public function addToCategory(Category $category, bool $isPrimary = false): void
    {
        $this->categories()->syncWithoutDetaching([
            $category->id => ['is_primary' => $isPrimary],
        ]);
    }

    public function addToCollection(Collection $collection, bool $featured = false, int $sort = 0): void
    {
        $this->collections()->syncWithoutDetaching([
            $collection->id => [
                'featured' => $featured,
                'sort' => $sort,
            ],
        ]);
    }

    public function getPrimaryCategory(): ?Category
    {
        return $this->categories()
            ->wherePivot('is_primary', true)
            ->first();
    }

    public function getLocalizedName(?string $locale = null): string
    {
        $locale = $locale ?? app()->getLocale();

        if (is_array($this->translations) && ! empty($this->translations)) {
            return $this->translations[$locale]['name']
                ?? $this->translations['de']['name']
                ?? $this->translations['en']['name']
                ?? $this->name;
        }

        return $this->name;
    }

    public function getLocalizedDescription(?string $locale = null): ?string
    {
        $locale = $locale ?? app()->getLocale();

        if (is_array($this->translations) && ! empty($this->translations)) {
            return $this->translations[$locale]['description']
                ?? $this->translations['de']['description']
                ?? $this->translations['en']['description']
                ?? $this->description;
        }

        return $this->description;
    }

    // Scopes

    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('featured', true);
    }

    public function scopeOfType($query, ProductType $type)
    {
        return $query->where('product_type', $type);
    }

    public function scopeInCategories($query, array $categoryIds)
    {
        return $query->whereHas('categories', function ($q) use ($categoryIds) {
            $q->whereIn('categories.id', $categoryIds);
        });
    }

    public function scopeInCollections($query, array $collectionIds)
    {
        return $query->whereHas('collections', function ($q) use ($collectionIds) {
            $q->whereIn('collections.id', $collectionIds);
        });
    }

    public function scopeWithActiveVariants($query)
    {
        return $query->whereHas('variants', function ($q) {
            $q->where('active', true);
        });
    }
}
