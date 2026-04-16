<?php

declare(strict_types=1);

namespace Src\Domain\Territories\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

final class Region extends Model
{
    protected $fillable = [
        'name',
        'country_id',
        'boundary_geojson',
    ];

    protected $casts = [
        'boundary_geojson' => 'array',
    ];

    public function country(): BelongsTo
    {
        return $this->belongsTo(\Src\Domain\Country\Entities\Country::class);
    }

    public function postalCodes(): HasMany
    {
        return $this->hasMany(PostalCode::class);
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(
            \Src\Domain\Users\Entities\User::class,
            'user_territories',
            'region_id',
            'user_id'
        )->withPivot('assigned_at', 'assigned_by');
    }
}
