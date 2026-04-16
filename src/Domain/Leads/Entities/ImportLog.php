<?php

declare(strict_types=1);

namespace Src\Domain\Leads\Entities;

use Illuminate\Database\Eloquent\Model;
use Src\Domain\Leads\Enums\ImportLogStatus;

class ImportLog extends Model
{
    protected $table = 'import_logs';

    protected $fillable = [
        'title',
        'status',
        'type',
        'total_items',
        'processed_items',
        'errors',
        'started_at',
        'completed_at',
        'metadata',
    ];

    protected $casts = [
        'status' => ImportLogStatus::class,
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
        'metadata' => 'array',
    ];
}
