<?php

declare(strict_types=1);

namespace Src\Domain\Geo\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Postleitzahl extends Model
{
    protected $table = 'postal_codes';

    protected $fillable = ['region_id', 'start_code', 'end_code'];

    public function region(): BelongsTo
    {
        return $this->belongsTo(Region::class);
    }
}
