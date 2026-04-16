<?php

declare(strict_types=1);

namespace Src\Domain\Customers\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CustomerYearlyRevenue extends Model
{
    protected $fillable = [
        'customer_id',
        'year',
        'revenue',
        'offer_volume',
        'currency_code',
    ];

    protected $casts = [
        'year' => 'integer',
        'revenue' => 'decimal:2',
        'offer_volume' => 'decimal:2',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }
}
