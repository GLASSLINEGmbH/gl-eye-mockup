<?php

declare(strict_types=1);

namespace Src\Domain\Leads\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Src\Domain\Users\Entities\User;

class LeadActivity extends Model
{
    protected $table = 'lead_activities';

    protected $fillable = [
        'lead_id',
        'user_id',
        'type',
        'activity_type',
        'old_value',
        'new_value',
        'content',
        'metadata',
    ];

    protected $casts = [
        'metadata' => 'array',
    ];

    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
