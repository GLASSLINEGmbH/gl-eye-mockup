<?php

declare(strict_types=1);

namespace Src\Domain\Customers\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Customer bank account
 */
class CustomerBankAccount extends Model
{
    protected $table = 'customer_bank_accounts';

    protected $fillable = [
        'customer_id',
        'bank_name',
        'account_holder',
        'iban',
        'bic',
        'account_number',
        'bank_code',
        'is_default',
    ];

    protected function casts(): array
    {
        return [
            'customer_id' => 'integer',
            'is_default' => 'boolean',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }
}
