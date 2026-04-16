<?php

declare(strict_types=1);

namespace Src\Domain\Geo\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Region extends Model
{
    protected $table = 'regions';

    protected $fillable = ['name', 'country_id', 'boundary_geojson'];

    public function land(): BelongsTo
    {
        return $this->belongsTo(Land::class, 'country_id');
    }

    public function postalCodes(): HasMany
    {
        return $this->hasMany(Postleitzahl::class, 'region_id');
    }
}
