<?php

declare(strict_types=1);

namespace Src\Domain\CustomProduct\Entities;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Collection;
use Src\Domain\Catalog\Entities\AttributeOption;
use Src\Domain\Catalog\Entities\UnitOfMeasure;
use Src\Domain\Shared\Traits\HasWorkspaceScope;
use Src\Domain\Users\Entities\User;
use Src\Domain\Workspace\Entities\Workspace;

class CustomProduct extends Model
{
    use HasFactory;
    use HasWorkspaceScope;

    protected static function newFactory()
    {
        return \Src\Domain\CustomProduct\Factories\CustomProductFactory::new();
    }

    protected $table = 'custom_products';

    protected $fillable = [
        'workspace_id',
        'created_by',
        'sku',
        'name',
        'translations',
        'description',
        'image_path',
        'unit_price',
        'minimum_price',
        'uom_id',
        'active',
    ];

    protected function casts(): array
    {
        return [
            'workspace_id' => 'integer',
            'created_by' => 'integer',
            'unit_price' => 'decimal:4',
            'minimum_price' => 'decimal:4',
            'uom_id' => 'integer',
            'active' => 'boolean',
            'translations' => 'array',
        ];
    }

    /**
     * Get localized name with fallback chain.
     */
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

    // Relationships

    public function workspace(): BelongsTo
    {
        return $this->belongsTo(Workspace::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function uom(): BelongsTo
    {
        return $this->belongsTo(UnitOfMeasure::class, 'uom_id');
    }

    public function attributeOptions(): BelongsToMany
    {
        return $this->belongsToMany(
            AttributeOption::class,
            'custom_product_attribute_options',
            'custom_product_id',
            'attribute_option_id'
        )->withPivot('attribute_id')->withTimestamps();
    }

    /**
     * Get selected attributes in a standardized format.
     */
    public function getSelectedAttributes(): Collection
    {
        return $this->attributeOptions()
            ->with('attribute')
            ->get()
            ->map(fn ($option) => [
                'attribute_code' => $option->attribute->code,
                'attribute_name' => $option->attribute->translations ?? ['de' => $option->attribute->name, 'en' => $option->attribute->name],
                'value' => $option->value,
                'label' => $option->getLocalizedLabel(),
                'filterable' => $option->attribute->filterable,
            ]);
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

    // Scopes

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('active', true);
    }
}
