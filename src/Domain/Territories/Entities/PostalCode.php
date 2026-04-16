<?php

declare(strict_types=1);

namespace Src\Domain\Territories\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class PostalCode extends Model
{
    protected $fillable = [
        'region_id',
        'start_code',
        'end_code',
    ];

    public function region(): BelongsTo
    {
        return $this->belongsTo(Region::class);
    }
}
