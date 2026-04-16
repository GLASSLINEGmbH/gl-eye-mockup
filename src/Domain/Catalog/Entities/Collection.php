<?php

declare(strict_types=1);

namespace Src\Domain\Catalog\Entities;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Src\Domain\Catalog\Enums\CollectionType;
use Src\Domain\Catalog\Factories\CollectionFactory;

class Collection extends Model
{
    use HasFactory;

    protected $table = 'collections';

    protected static function newFactory()
    {
        return CollectionFactory::new();
    }

    protected $fillable = [
        'name',
        'slug',
        'description',
        'type',
        'category_id',
        'image_path',
        'sort',
        'active',
        'featured',
        'valid_from',
        'valid_until',
        'translations',
    ];

    protected function casts(): array
    {
        return [
            'type' => CollectionType::class,
            'active' => 'boolean',
            'featured' => 'boolean',
            'sort' => 'integer',
            'valid_from' => 'datetime',
            'valid_until' => 'datetime',
            'translations' => 'array',
        ];
    }

    // Relationships

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'collection_product')
            ->withPivot('featured', 'sort')
            ->withTimestamps();
    }

    public function componentCategories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'category_collection')
            ->withPivot('sort')
            ->withTimestamps();
    }

    public function variants(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(ProductVariant::class);
    }

    // Business Logic

    public function isValid(?string $at = null): bool
    {
        $checkDate = $at ? new \DateTime($at) : now();

        if ($this->valid_from && $checkDate < $this->valid_from) {
            return false;
        }

        if ($this->valid_until && $checkDate > $this->valid_until) {
            return false;
        }

        return true;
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

    public function getLocalizedOfferText(?string $locale = null): ?string
    {
        $locale = $locale ?? app()->getLocale();

        if (! is_array($this->translations) || empty($this->translations)) {
            return null;
        }

        return $this->translations[$locale]['offer_text']
            ?? $this->translations['de']['offer_text']
            ?? $this->translations['en']['offer_text']
            ?? null;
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

    public function scopeOfType($query, CollectionType $type)
    {
        return $query->where('type', $type);
    }

    public function scopeValid($query, ?string $at = null)
    {
        $checkDate = $at ? new \DateTime($at) : now();

        return $query->where(function ($q) use ($checkDate) {
            $q->whereNull('valid_from')
                ->orWhere('valid_from', '<=', $checkDate);
        })->where(function ($q) use ($checkDate) {
            $q->whereNull('valid_until')
                ->orWhere('valid_until', '>=', $checkDate);
        });
    }

    public function scopeByCategory($query, ?int $categoryId)
    {
        if ($categoryId) {
            return $query->where('category_id', $categoryId);
        }

        return $query;
    }
}
