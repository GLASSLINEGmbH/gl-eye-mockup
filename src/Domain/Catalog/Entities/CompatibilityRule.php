<?php

declare(strict_types=1);

namespace Src\Domain\Catalog\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Src\Domain\Catalog\Enums\CompatibilityType;

class CompatibilityRule extends Model
{
    protected $table = 'compatibility_rules';

    protected $fillable = [
        'source_variant_id',
        'target_variant_id',
        'type',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'type' => CompatibilityType::class,
        ];
    }

    // Relationships

    public function sourceVariant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class, 'source_variant_id');
    }

    public function targetVariant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class, 'target_variant_id');
    }

    // Scopes

    public function scopeOfType($query, CompatibilityType $type)
    {
        return $query->where('type', $type);
    }

    public function scopeForVariant($query, int $variantId)
    {
        return $query->where('source_variant_id', $variantId)
            ->orWhere('target_variant_id', $variantId);
    }
}
