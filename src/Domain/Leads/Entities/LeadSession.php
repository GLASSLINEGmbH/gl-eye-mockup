<?php

declare(strict_types=1);

namespace Src\Domain\Leads\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LeadSession extends Model
{
    protected $table = 'lead_sessions';

    protected $fillable = [
        'lead_id',
        'session_guid',
        'started_at',
        'last_activity_at',
        'duration_seconds',
        'language',
        'video_url',
        'referer_url',
        'referer_medium',
        'referer_source',
        'referer_term',
        'campaign',
        'offline_campaign',
        'clicks',
        'raw_data',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'last_activity_at' => 'datetime',
        'campaign' => 'boolean',
        'offline_campaign' => 'boolean',
        'raw_data' => 'array',
    ];

    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class);
    }

    public function visits(): HasMany
    {
        return $this->hasMany(LeadVisit::class, 'session_id');
    }
}
