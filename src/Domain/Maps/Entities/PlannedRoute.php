<?php

declare(strict_types=1);

namespace Src\Domain\Maps\Entities;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Src\Domain\Users\Entities\User;
use Src\Domain\Workspace\Entities\Workspace;

class PlannedRoute extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'workspace_id',
        'name',
        'starting_address',
        'starting_lat',
        'starting_lng',
        'total_distance_meters',
        'total_duration_seconds',
        'optimized',
    ];

    protected $casts = [
        'starting_lat' => 'float',
        'starting_lng' => 'float',
        'total_distance_meters' => 'integer',
        'total_duration_seconds' => 'integer',
        'optimized' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function workspace(): BelongsTo
    {
        return $this->belongsTo(Workspace::class);
    }

    public function stops(): HasMany
    {
        return $this->hasMany(PlannedRouteStop::class)->orderBy('order');
    }
}
