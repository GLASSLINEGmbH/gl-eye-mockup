<?php

namespace Src\Domain\TermsPackages\Entities;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Src\Domain\Customers\Entities\DeliveryTermType;
use Src\Domain\Customers\Entities\PaymentTermType;
use Src\Domain\Customers\Entities\ShippingMethodType;
use Src\Domain\TermsPackages\Factories\TermsPackageFactory;

class TermsPackage extends Model
{
    use HasFactory;

    protected $table = 'terms_packages';

    protected $fillable = [
        'workspace_id',
        'name',
        'description',
        'payment_term_type_id',
        'delivery_term_type_id',
        'shipping_method_type_id',
        'is_default',
    ];

    protected function casts(): array
    {
        return [
            'is_default' => 'boolean',
        ];
    }

    protected static function newFactory(): TermsPackageFactory
    {
        return TermsPackageFactory::new();
    }

    // Relationships
    public function workspace(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Workspace::class, 'workspace_id');
    }

    public function paymentTermType(): BelongsTo
    {
        return $this->belongsTo(PaymentTermType::class, 'payment_term_type_id');
    }

    public function deliveryTermType(): BelongsTo
    {
        return $this->belongsTo(DeliveryTermType::class, 'delivery_term_type_id');
    }

    public function shippingMethodType(): BelongsTo
    {
        return $this->belongsTo(ShippingMethodType::class, 'shipping_method_type_id');
    }

    // Business logic
    public function setAsDefault(): void
    {
        // Unset other defaults in this workspace
        static::where('workspace_id', $this->workspace_id)
            ->where('id', '!=', $this->id)
            ->update(['is_default' => false]);

        $this->is_default = true;
        $this->save();
    }

    // New Many-to-Many relationships for package options
    public function paymentOptions(): BelongsToMany
    {
        return $this->belongsToMany(
            PaymentTermType::class,
            'terms_package_payment_options',
            'terms_package_id',
            'payment_term_type_id'
        )->withPivot('is_default')->withTimestamps();
    }

    public function deliveryOptions(): BelongsToMany
    {
        return $this->belongsToMany(
            DeliveryTermType::class,
            'terms_package_delivery_options',
            'terms_package_id',
            'delivery_term_type_id'
        )->withPivot('is_default')->withTimestamps();
    }

    public function shippingMethodOptions(): BelongsToMany
    {
        return $this->belongsToMany(
            ShippingMethodType::class,
            'terms_package_shipping_method_options',
            'terms_package_id',
            'shipping_method_type_id'
        )->withPivot('is_default')->withTimestamps();
    }

    // Helper methods to get default option IDs
    public function getDefaultPaymentOptionId(): ?int
    {
        if ($this->relationLoaded('paymentOptions')) {
            return $this->paymentOptions->first(fn ($opt) => $opt->pivot->is_default)?->id;
        }

        return $this->paymentOptions()->wherePivot('is_default', true)->first()?->id;
    }

    public function getDefaultDeliveryOptionId(): ?int
    {
        if ($this->relationLoaded('deliveryOptions')) {
            return $this->deliveryOptions->first(fn ($opt) => $opt->pivot->is_default)?->id;
        }

        return $this->deliveryOptions()->wherePivot('is_default', true)->first()?->id;
    }

    public function getDefaultShippingMethodOptionId(): ?int
    {
        if ($this->relationLoaded('shippingMethodOptions')) {
            return $this->shippingMethodOptions->first(fn ($opt) => $opt->pivot->is_default)?->id;
        }

        return $this->shippingMethodOptions()->wherePivot('is_default', true)->first()?->id;
    }

}
