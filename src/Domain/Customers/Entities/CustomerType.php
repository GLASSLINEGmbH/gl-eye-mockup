<?php

declare(strict_types=1);

namespace Src\Domain\Customers\Entities;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Customer type reference data
 */
class CustomerType extends Model
{
    use HasFactory;

    protected static function newFactory(): \Src\Domain\Customers\Factories\CustomerTypeFactory
    {
        return \Src\Domain\Customers\Factories\CustomerTypeFactory::new();
    }

    protected $table = 'customer_types';

    protected $fillable = [
        'code',
        'name',
        'description',
        'active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function customers(): HasMany
    {
        return $this->hasMany(Customer::class);
    }

    public function scopeActive($query)
    {
        return $query->where('active', true);
    }
}
