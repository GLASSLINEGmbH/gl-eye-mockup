<?php

declare(strict_types=1);

namespace Src\Domain\Customers\Entities;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Customer business metrics and statistics
 */
class CustomerMetric extends Model
{
    use HasFactory;

    protected static function newFactory(): \Src\Domain\Customers\Factories\CustomerMetricFactory
    {
        return \Src\Domain\Customers\Factories\CustomerMetricFactory::new();
    }

    protected $table = 'customer_metrics';

    protected $fillable = [
        'customer_id',
        'total_orders',
        'total_value',
        'credit_limit',
        'last_order_date',
    ];

    protected function casts(): array
    {
        return [
            'customer_id' => 'integer',
            'total_orders' => 'integer',
            'total_value' => 'decimal:2',
            'credit_limit' => 'decimal:2',
            'last_order_date' => 'date',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * Record a new order for this customer
     */
    public function recordOrder(float $orderValue): void
    {
        $this->increment('total_orders');
        $this->increment('total_value', $orderValue);
        $this->last_order_date = now()->toDateString();
        $this->save();
    }

    /**
     * Check if customer is within credit limit
     */
    public function isWithinCreditLimit(float $additionalAmount = 0): bool
    {
        if ($this->credit_limit <= 0) {
            return true; // No limit set
        }

        return ($this->total_value + $additionalAmount) <= $this->credit_limit;
    }

    /**
     * Get remaining credit
     */
    public function remainingCredit(): float
    {
        if ($this->credit_limit <= 0) {
            return PHP_FLOAT_MAX;
        }

        return max(0, $this->credit_limit - $this->total_value);
    }
}
