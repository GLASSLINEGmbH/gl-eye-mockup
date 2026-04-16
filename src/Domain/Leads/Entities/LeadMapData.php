<?php

declare(strict_types=1);

namespace Src\Domain\Leads\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeadMapData extends Model
{
    protected $table = 'lead_map_data';

    protected $fillable = [
        'lead_id',
        'latitude',
        'longitude',
        'visited',
        'last_visited_at',
        'shape',
        'shape_changed_at',
        'notes',
        'cached_colors',
        'location_type',
        'viewport',
        'partial_match',
    ];

    protected $casts = [
        'latitude' => 'float',
        'longitude' => 'float',
        'visited' => 'boolean',
        'last_visited_at' => 'datetime',
        'shape_changed_at' => 'datetime',
        'cached_colors' => 'array',
        'viewport' => 'array',
        'partial_match' => 'boolean',
    ];

    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class);
    }
}
