<?php

declare(strict_types=1);

namespace Src\Domain\Offer\Entities;

use Illuminate\Database\Eloquent\Model;

/**
 * OfferStep entity.
 * Represents a workflow step in the offer creation process.
 */
class OfferStep extends Model
{
    protected $table = 'offer_steps';

    protected $fillable = [
        'step_number',
        'name',
        'description',
        'icon',
        'active',
    ];

    protected function casts(): array
    {
        return [
            'step_number' => 'integer',
            'active' => 'boolean',
        ];
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('step_number');
    }
}
