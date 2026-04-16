<?php

declare(strict_types=1);

namespace Src\Domain\Maps\Entities;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class PlannedRouteStop extends Model
{
    use HasFactory;

    protected $fillable = [
        'planned_route_id',
        'stoppable_type',
        'stoppable_id',
        'order',
        'name',
        'address',
        'lat',
        'lng',
        'leg_distance_meters',
        'leg_duration_seconds',
    ];

    protected $casts = [
        'order' => 'integer',
        'lat' => 'float',
        'lng' => 'float',
        'leg_distance_meters' => 'integer',
        'leg_duration_seconds' => 'integer',
    ];

    public function route(): BelongsTo
    {
        return $this->belongsTo(PlannedRoute::class, 'planned_route_id');
    }

    public function stoppable(): MorphTo
    {
        return $this->morphTo();
    }
}
