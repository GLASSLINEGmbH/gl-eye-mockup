<?php

declare(strict_types=1);

namespace Src\Domain\Maps\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Src\Domain\Customers\Entities\Customer;

class CustomerMapData extends Model
{
    protected $table = 'customer_map_data';

    protected $fillable = [
        'customer_id',
        'latitude',
        'longitude',
        'map_visited',
        'map_last_visited_at',
        'map_shape',
        'map_notes',
        'cached_colors',
        'location_type',
        'viewport',
        'partial_match',
    ];

    protected $casts = [
        'latitude' => 'float',
        'longitude' => 'float',
        'map_visited' => 'boolean',
        'map_last_visited_at' => 'datetime',
        'cached_colors' => 'array',
        'box_given' => 'boolean',
        'participants' => 'array',
        'viewport' => 'array',
        'partial_match' => 'boolean',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }
}
