<?php

declare(strict_types=1);

namespace Src\Domain\Customers\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Src\Domain\Customers\Enums\Salutation;

/**
 * Customer contact person
 */
class CustomerContactPerson extends Model
{
    protected $table = 'customer_contact_persons';

    protected $fillable = [
        'customer_id',
        'salutation',
        'first_name',
        'last_name',
        'department',
        'function',
        'phone',
        'fax',
        'mobile',
        'email',
        'email_private',
        'homepage',
        'phone_private',
        'fax_private',
        'is_main_contact',
        'crm_sync',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'customer_id' => 'integer',
            'salutation' => Salutation::class,
            'is_main_contact' => 'boolean',
            'crm_sync' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function fullName(): string
    {
        return trim($this->first_name.' '.$this->last_name);
    }

    public function displayName(): string
    {
        $salutation = $this->salutation?->label() ?? '';
        $name = $this->fullName();

        return trim($salutation.' '.$name);
    }
}
