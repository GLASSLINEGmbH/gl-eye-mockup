<?php

declare(strict_types=1);

namespace Src\Domain\Leads\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeadVisit extends Model
{
    protected $table = 'lead_visits';

    protected $fillable = [
        'session_id',
        'url',
        'page_title',
        'referer_url',
        'referer_medium',
        'referer_source',
        'started_at',
        'ended_at',
        'duration_seconds',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'ended_at' => 'datetime',
    ];

    public function session(): BelongsTo
    {
        return $this->belongsTo(LeadSession::class, 'session_id');
    }
}
