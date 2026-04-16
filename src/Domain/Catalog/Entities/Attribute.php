<?php

declare(strict_types=1);

namespace Src\Domain\Catalog\Entities;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Src\Domain\Catalog\Enums\AttributeType;
use Src\Domain\Catalog\Factories\AttributeFactory;

class Attribute extends Model
{
    use HasFactory;

    protected $table = 'attributes';

    protected $fillable = [
        'code',
        'name',
        'type',
        'unit',
        'config_json',
        'validation_rules',
        'visibility_rules',
        'filterable',
        'active',
        'translations',
    ];

    protected function casts(): array
    {
        return [
            'type' => AttributeType::class,
            'config_json' => 'array',
            'validation_rules' => 'array',
            'visibility_rules' => 'array',
            'filterable' => 'boolean',
            'active' => 'boolean',
            'translations' => 'array',
        ];
    }

    protected static function newFactory(): AttributeFactory
    {
        return AttributeFactory::new();
    }

    // Relationships

    public function options(): HasMany
    {
        return $this->hasMany(AttributeOption::class);
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'category_attributes')
            ->withPivot('required', 'visible', 'default_value')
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

    public function scopeFilterable($query)
    {
        return $query->where('filterable', true);
    }

    public function scopeOfType($query, AttributeType $type)
    {
        return $query->where('type', $type);
    }
}
