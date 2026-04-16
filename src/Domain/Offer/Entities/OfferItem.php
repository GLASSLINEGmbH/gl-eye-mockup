<?php

declare(strict_types=1);

namespace Src\Domain\Offer\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * OfferItem entity.
 * Represents a line item in an offer.
 */
class OfferItem extends Model
{
    protected $table = 'offer_items';

    protected $fillable = [
        'offer_id',
        'item_id',
        'product_id',
        'product_variant_id',
        'custom_product_id',
        'name',
        'quantity',
        'uom',
        'unit_price',
        'discount',
        'delivery_length',
        'variant_attributes',
        'price_net',
        'discount_value',
        'price_total_net',
    ];

    protected function casts(): array
    {
        return [
            'offer_id' => 'integer',
            'product_id' => 'integer',
            'product_variant_id' => 'integer',
            'custom_product_id' => 'integer',
            'quantity' => 'decimal:3',
            'unit_price' => 'decimal:4',
            'discount' => 'decimal:2',
            'variant_attributes' => 'array',
            'price_net' => 'decimal:4',
            'discount_value' => 'decimal:4',
            'price_total_net' => 'decimal:4',
        ];
    }

    // Relationships
    public function offer(): BelongsTo
    {
        return $this->belongsTo(Offer::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(\Src\Domain\Catalog\Entities\Product::class);
    }

    public function productVariant(): BelongsTo
    {
        return $this->belongsTo(\Src\Domain\Catalog\Entities\ProductVariant::class);
    }

    public function customProduct(): BelongsTo
    {
        return $this->belongsTo(\Src\Domain\CustomProduct\Entities\CustomProduct::class);
    }

    /**
     * Check if this item references a custom product.
     */
    public function isCustomProduct(): bool
    {
        return $this->custom_product_id !== null;
    }

    // Business logic methods
    public function calculateLineTotal(float $additionalDiscountPercent = 0.0): float
    {
        $baseTotal = $this->calculateBaseTotal();

        // Apply item discount
        $itemDiscountAmount = $baseTotal * ($this->discount / 100);
        $totalAfterItemDiscount = $baseTotal - $itemDiscountAmount;

        // Apply additional discount (e.g., global discount)
        if ($additionalDiscountPercent > 0) {
            $additionalDiscountAmount = $totalAfterItemDiscount * ($additionalDiscountPercent / 100);

            return $totalAfterItemDiscount - $additionalDiscountAmount;
        }

        return $totalAfterItemDiscount;
    }

    public function updateQuantity(float $quantity): void
    {
        if ($quantity <= 0) {
            throw new \DomainException('Quantity must be greater than zero.');
        }

        $this->quantity = $quantity;
        $this->recalculatePricing();
    }

    public function updateDiscount(float $discount): void
    {
        if ($discount < 0 || $discount > 100) {
            throw new \DomainException('Discount must be between 0 and 100.');
        }

        $this->discount = $discount;
        $this->recalculatePricing();
    }

    protected function recalculatePricing(): void
    {
        $baseTotal = $this->calculateBaseTotal();
        $this->discount_value = $baseTotal * ($this->discount / 100);
        $this->price_net = $baseTotal - $this->discount_value;
        $this->price_total_net = $this->price_net;
    }

    /**
     * Calculate base total based on UOM.
     * For meter-based UOM: price * (delivery_length_mm / 1000) * quantity
     * For piece-based UOM: price * quantity
     */
    protected function calculateBaseTotal(): float
    {
        $uom = strtolower($this->uom ?? '');

        // Check if UOM is meter-based
        if (in_array($uom, ['lfdm', 'm', 'meter'])) {
            // Extract delivery length in mm
            $deliveryLengthMm = 0;
            if ($this->delivery_length) {
                $deliveryLengthMm = $this->parseDeliveryLength($this->delivery_length);
            } elseif ($this->productVariant && $this->productVariant->length) {
                $deliveryLengthMm = (float) $this->productVariant->length;
            }

            // Convert mm to meters and calculate total meters
            $totalMeters = ($deliveryLengthMm / 1000) * $this->quantity;

            return $this->unit_price * $totalMeters;
        }

        // For pieces (Stk)
        return $this->unit_price * $this->quantity;
    }

    /**
     * Parse delivery length handling European number formatting.
     * Examples: "3.000 mm" -> 3000, "3000" -> 3000, "3.5" -> 3.5
     */
    protected function parseDeliveryLength(string $value): float
    {
        // Remove units and whitespace
        $cleaned = preg_replace('/\s*(mm|m)\s*$/i', '', trim($value));

        // Check if this looks like European formatting (X.XXX where dots separate thousands)
        // If there's a dot followed by exactly 3 digits at the end, it's a thousands separator
        if (preg_match('/^(\d{1,3}(?:\.\d{3})+)$/', $cleaned)) {
            // Remove dots (thousands separators): "3.000" -> "3000"
            return (float) str_replace('.', '', $cleaned);
        }

        // Otherwise treat as normal decimal: "3.5" -> 3.5
        return (float) $cleaned;
    }
}
