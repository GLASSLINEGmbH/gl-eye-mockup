<?php

declare(strict_types=1);

namespace Src\Domain\Leads\Entities;

use Illuminate\Database\Eloquent\Model;

class LeadSource extends Model
{
    protected $table = 'lead_sources';

    protected $fillable = [
        'name',
        'identifier',
        'active',
    ];

    protected $casts = [
        'active' => 'boolean',
    ];
}
