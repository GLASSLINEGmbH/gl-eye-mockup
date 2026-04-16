<?php

declare(strict_types=1);

namespace Src\Domain\Leads\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeadInteraction extends Model
{
    protected $table = 'lead_interactions';

    protected $fillable = [
        'lead_id',
        'called',
        'emailed',
        'last_called_at',
        'last_emailed_at',
    ];

    protected $casts = [
        'called' => 'boolean',
        'emailed' => 'boolean',
        'last_called_at' => 'datetime',
        'last_emailed_at' => 'datetime',
    ];

    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class);
    }
}
