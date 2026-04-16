<?php

declare(strict_types=1);

namespace Src\Domain\Catalog\Entities;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Src\Domain\Catalog\Enums\CategoryType;
use Src\Domain\Catalog\Factories\CategoryFactory;

class Category extends Model
{
    use HasFactory;

    protected $table = 'categories';

    protected static function newFactory()
    {
        return CategoryFactory::new();
    }

    protected $fillable = [
        'name',
        'slug',
        'parent_id',
        'type',
        'description',
        'icon',
        'sort',
        'active',
        'translations',
    ];

    protected function casts(): array
    {
        return [
            'type' => CategoryType::class,
            'active' => 'boolean',
            'sort' => 'integer',
            'translations' => 'array',
        ];
    }

    // Relationships

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'category_product')
            ->withPivot('is_primary')
            ->withTimestamps();
    }

    public function attributes(): BelongsToMany
    {
        return $this->belongsToMany(Attribute::class, 'category_attributes')
            ->withPivot('required', 'visible', 'default_value')
            ->withTimestamps();
    }

    public function collections(): HasMany
    {
        return $this->hasMany(Collection::class);
    }

    public function componentCollections(): BelongsToMany
    {
        return $this->belongsToMany(Collection::class, 'category_collection')
            ->withPivot('sort')
            ->withTimestamps();
    }

    // Business Logic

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

    // Scopes

    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    public function scopeOfType($query, CategoryType $type)
    {
        return $query->where('type', $type);
    }

    public function scopeTopLevel($query)
    {
        return $query->whereNull('parent_id');
    }

    public function scopeWithChildren($query)
    {
        return $query->with('children');
    }
}
