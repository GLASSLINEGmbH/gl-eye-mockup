<?php

declare(strict_types=1);

namespace Src\Domain\Pricing\Entities;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Src\Domain\Catalog\Entities\ProductVariant;
use Src\Domain\Catalog\Entities\UnitOfMeasure;

class Price extends Model
{
    use HasFactory;

    protected static function newFactory()
    {
        return \Src\Domain\Pricing\Factories\PriceFactory::new();
    }

    protected $table = 'prices';

    protected $fillable = [
        'price_list_id',
        'variant_id',
        'uom_id',
        'amount',
        'minimum_price',
        'min_quantity',
        'active',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:4',
            'minimum_price' => 'decimal:4',
            'min_quantity' => 'integer',
            'active' => 'boolean',
        ];
    }

    // Relationships

    public function priceList(): BelongsTo
    {
        return $this->belongsTo(PriceList::class);
    }

    public function variant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class, 'variant_id');
    }

    public function uom(): BelongsTo
    {
        return $this->belongsTo(UnitOfMeasure::class, 'uom_id');
    }
}
