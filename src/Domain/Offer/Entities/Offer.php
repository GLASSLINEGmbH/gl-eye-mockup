<?php

declare(strict_types=1);

namespace Src\Domain\Offer\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Src\Domain\Offer\Enums\OfferSalesStage;
use Src\Domain\Offer\Enums\OfferStatus;
use Src\Domain\Shared\Traits\HasWorkspaceScope;

/**
 * Offer entity.
 * Represents a sales offer with line items.
 */
class Offer extends Model
{
    use HasWorkspaceScope;
    use \Illuminate\Database\Eloquent\Factories\HasFactory;

    protected $table = 'offers';

    protected static function newFactory()
    {
        return \Src\Domain\Offer\Factories\OfferFactory::new();
    }

    protected $fillable = [
        'offer_no',
        'workspace_id',
        'country_id',
        'currency_id',
        'customer_id',
        'user_id',
        'system_id',
        'price_list_id',
        'template_id',
        'title',
        'status',
        'sales_stage',
        'vat_rate',
        'global_discount',
        'subtotal',
        'vat',
        'total',
        'delivery_cost',
        'packaging_cost',
        'current_step',
        'valid_until',
        'notes',

        'payment_term_type_id',
        'delivery_term_type_id',
        'shipping_method_type_id',

        'contact_partner_ids',
        'system_configuration',
        'pdf_preview_confirmed_at',
        'confirmed_by',
        'viewed_at',
        'view_count',
    ];

    protected function casts(): array
    {
        return [
            'workspace_id' => 'integer',
            'country_id' => 'integer',
            'currency_id' => 'integer',
            'customer_id' => 'integer',
            'user_id' => 'integer',
            'system_id' => 'integer',
            'price_list_id' => 'integer',
            'template_id' => 'integer',
            'status' => OfferStatus::class,
            'sales_stage' => OfferSalesStage::class,
            'vat_rate' => 'decimal:2',
            'global_discount' => 'decimal:2',
            'subtotal' => 'decimal:4',
            'vat' => 'decimal:4',
            'total' => 'decimal:4',
            'delivery_cost' => 'decimal:2',
            'packaging_cost' => 'decimal:2',
            'current_step' => 'integer',
            'valid_until' => 'datetime',
            'contact_partner_ids' => 'array',
            'system_configuration' => 'array',
            'pdf_preview_confirmed_at' => 'datetime',
            'confirmed_by' => 'integer',
            'viewed_at' => 'datetime',
            'view_count' => 'integer',
        ];
    }

    // Relationships
    // Relationship handled by HasWorkspaceScope trait

    public function country(): BelongsTo
    {
        return $this->belongsTo(\Src\Domain\Country\Entities\Country::class);
    }

    public function currency(): BelongsTo
    {
        return $this->belongsTo(\Src\Domain\Currency\Entities\Currency::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(\Src\Domain\Customers\Entities\Customer::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class);
    }

    public function system(): BelongsTo
    {
        return $this->belongsTo(\Src\Domain\Catalog\Entities\Collection::class, 'system_id');
    }

    public function priceList(): BelongsTo
    {
        return $this->belongsTo(\Src\Domain\Pricing\Entities\PriceList::class);
    }

    public function template(): BelongsTo
    {
        return $this->belongsTo(OfferTemplate::class);
    }

    public function confirmedByUser(): BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class, 'confirmed_by');
    }

    public function items(): HasMany
    {
        return $this->hasMany(OfferItem::class, 'offer_id')->orderBy('id');
    }

    public function paymentTermType(): BelongsTo
    {
        return $this->belongsTo(\Src\Domain\Customers\Entities\PaymentTermType::class);
    }

    public function deliveryTermType(): BelongsTo
    {
        return $this->belongsTo(\Src\Domain\Customers\Entities\DeliveryTermType::class);
    }

    public function shippingMethodType(): BelongsTo
    {
        return $this->belongsTo(\Src\Domain\Customers\Entities\ShippingMethodType::class);
    }

    public function emails(): MorphMany
    {
        return $this->morphMany(\Src\Domain\Shared\Entities\OutboxEmail::class, 'related');
    }

    // Business logic methods
    public function calculateTotals(): void
    {
        // 1. Calculate subtotal from line items
        $this->subtotal = $this->items->sum(fn ($item) => $item->price_total_net);

        // 2. Determine discount percentage using multiplicative stacking
        $customerDiscount = 0;

        if ($this->customer && ! empty($this->customer->discounts) && is_array($this->customer->discounts)) {
            // Stack discounts multiplicatively: 25% + 30% = 47.5% (not 55%)
            // Formula: applied = 1 - [(1-0.25) × (1-0.30)] = 1 - 0.525 = 0.475 = 47.5%
            $multiplier = array_reduce(
                $this->customer->discounts,
                fn ($carry, $percentage) => $carry * (1 - ((float) $percentage) / 100),
                1.0
            );

            $customerDiscount = (1 - $multiplier) * 100;
        }

        // If customer has discount from preferences, use it; otherwise use manual global_discount
        $discountPercent = $customerDiscount > 0 ? $customerDiscount : ($this->global_discount ?? 0);

        // Store the applied discount for reference
        $this->global_discount = (float) $discountPercent;

        // 3. Apply discount to subtotal
        $discountAmount = $this->subtotal * ($discountPercent / 100);
        $subtotalAfterDiscount = $this->subtotal - $discountAmount;

        // 4. Add delivery and packaging costs
        $subtotalWithCosts = $subtotalAfterDiscount + ($this->delivery_cost ?? 0) + ($this->packaging_cost ?? 0);

        // 5. Calculate VAT on the total (after discount, with delivery/packaging)
        $this->vat = $subtotalWithCosts * ($this->vat_rate / 100);

        // 6. Calculate final total
        $this->total = $subtotalWithCosts + $this->vat;
    }

    public function applyGlobalDiscount(float $discountPercent): void
    {
        if ($discountPercent < 0 || $discountPercent > 100) {
            throw new \DomainException('Global discount must be between 0 and 100.');
        }

        $this->global_discount = $discountPercent;
        $this->calculateTotals();
    }

    public function isExpired(): bool
    {
        if (! $this->valid_until) {
            return false;
        }

        return $this->valid_until->isPast();
    }

    public function initializeSalesStage(): void
    {
        $this->sales_stage ??= \Src\Domain\Offer\Enums\OfferSalesStage::BudgetPriceIndication;
    }

    public function changeSalesStage(\Src\Domain\Offer\Enums\OfferSalesStage $salesStage): void
    {
        if (
            $this->sales_stage instanceof \Src\Domain\Offer\Enums\OfferSalesStage &&
            $salesStage->sortOrder() < $this->sales_stage->sortOrder()
        ) {
            throw new \DomainException('Sales stage cannot move backwards.');
        }

        $this->sales_stage = $salesStage;
    }

    public function advanceSalesStageOnSend(): void
    {
        $this->initializeSalesStage();

        if ($this->sales_stage === \Src\Domain\Offer\Enums\OfferSalesStage::BudgetPriceIndication) {
            $this->sales_stage = \Src\Domain\Offer\Enums\OfferSalesStage::OfferCreatedNoSalesContext;
        }
    }

    public function canBeEdited(): bool
    {
        return $this->status->isEditable();
    }

    public function canBeConfirmed(): bool
    {
        try {
            $this->validateConfirmation();

            return true;
        } catch (\DomainException) {
            return false;
        }
    }

    public function validateConfirmation(): void
    {
        if (! $this->customer_id) {
            throw new \DomainException('Customer must be selected.');
        }

        if (! $this->customer || $this->customer->addresses->isEmpty()) {
            throw new \DomainException('Customer must have at least one address.');
        }

        if ($this->items->isEmpty()) {
            throw new \DomainException('Offer must have at least one item.');
        }

        if ((! $this->payment_term_type_id && ! $this->customer->payment_term_type_id)) {
            throw new \DomainException('Payment terms must be selected.');
        }

        if ((! $this->delivery_term_type_id && ! $this->customer->delivery_term_type_id)) {
            throw new \DomainException('Delivery terms must be selected.');
        }

        if (empty($this->contact_partner_ids)) {
            throw new \DomainException('At least one contact partner must be selected.');
        }
    }

    public function moveToStep(int $step): void
    {
        if ($step < 1 || $step > 5) {
            throw new \DomainException('Invalid step number. Must be between 1 and 5.');
        }

        $this->current_step = $step;
    }
}
