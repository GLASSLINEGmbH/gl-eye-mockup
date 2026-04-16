<?php

declare(strict_types=1);

namespace Src\Domain\Offer\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Src\Domain\Offer\Enums\TemplateBlockType;

/**
 * OfferTemplateBlock entity.
 * Represents a block within an offer template.
 */
class OfferTemplateBlock extends Model
{
    protected $table = 'offer_template_blocks';

    protected $fillable = [
        'offer_template_id',
        'type',
        'content_json',
        'sort_order',
        'active',
    ];

    protected function casts(): array
    {
        return [
            'offer_template_id' => 'integer',
            'type' => TemplateBlockType::class,
            'content_json' => 'array',
            'sort_order' => 'integer',
            'active' => 'boolean',
        ];
    }

    // Relationships
    public function template(): BelongsTo
    {
        return $this->belongsTo(OfferTemplate::class, 'offer_template_id');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('active', true);
    }
}
