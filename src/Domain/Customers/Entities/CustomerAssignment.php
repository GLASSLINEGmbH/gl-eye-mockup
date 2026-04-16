<?php

declare(strict_types=1);

namespace Src\Domain\Customers\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Customer CRM assignment data
 */
class CustomerAssignment extends Model
{
    protected $table = 'customer_assignments';

    protected $fillable = [
        'customer_id',
        'assigned_user_id',
        'representative_id',
        'created_by_user_id',
        'customer_since',
        'last_contact_at',
    ];

    protected function casts(): array
    {
        return [
            'customer_id' => 'integer',
            'assigned_user_id' => 'integer',
            'representative_id' => 'integer',
            'created_by_user_id' => 'integer',
            'customer_since' => 'date',
            'last_contact_at' => 'datetime',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function assignedUser(): BelongsTo
    {
        return $this->belongsTo(\Src\Domain\Users\Entities\User::class, 'assigned_user_id');
    }

    public function representative(): BelongsTo
    {
        return $this->belongsTo(\Src\Domain\Users\Entities\User::class, 'representative_id');
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(\Src\Domain\Users\Entities\User::class, 'created_by_user_id');
    }
}
