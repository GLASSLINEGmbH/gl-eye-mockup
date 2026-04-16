<?php

declare(strict_types=1);

namespace Src\Domain\Customers\Entities;

use Illuminate\Database\Eloquent\Model;

/**
 * Delivery term type reference data
 */
class DeliveryTermType extends Model
{
    use \Illuminate\Database\Eloquent\Factories\HasFactory;

    protected static function newFactory(): \Src\Domain\Customers\Factories\DeliveryTermTypeFactory
    {
        return \Src\Domain\Customers\Factories\DeliveryTermTypeFactory::new();
    }

    protected $table = 'delivery_term_types';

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

    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }
}
