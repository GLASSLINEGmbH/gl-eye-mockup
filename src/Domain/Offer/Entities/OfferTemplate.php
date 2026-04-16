<?php

declare(strict_types=1);

namespace Src\Domain\Offer\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * OfferTemplate entity.
 * Represents a template for offer generation.
 */
class OfferTemplate extends Model
{
    protected $table = 'offer_templates';

    protected $fillable = [
        'name',
        'locale',
        'workspace_id',
        'active',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'workspace_id' => 'integer',
            'active' => 'boolean',
        ];
    }

    // Relationships
    public function workspace(): BelongsTo
    {
        return $this->belongsTo(\Src\Domain\Workspace\Entities\Workspace::class);
    }

    public function blocks(): HasMany
    {
        return $this->hasMany(OfferTemplateBlock::class, 'offer_template_id')->orderBy('sort_order');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    public function scopeForLocale($query, string $locale)
    {
        return $query->where('locale', $locale);
    }
}
