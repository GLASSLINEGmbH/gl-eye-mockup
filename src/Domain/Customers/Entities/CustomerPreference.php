<?php

declare(strict_types=1);

namespace Src\Domain\Customers\Entities;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Src\Domain\Customers\Enums\ContactMethod;

/**
 * Customer preferences - now only stores terms_package_id
 * Individual terms are accessed through the package relationship
 */
class CustomerPreference extends Model
{
    protected $table = 'customer_preferences';

    protected $fillable = [
        'customer_id',
        'preferred_contact_method',
    ];

    protected function casts(): array
    {
        return [
            'customer_id' => 'integer',
            'preferred_contact_method' => ContactMethod::class,
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * Get the terms package through the customer relationship
     */
    public function termsPackage(): ?object
    {
        return $this->customer?->termsPackage;
    }

    /**
     * Accessor: Get payment term type ID from the package
     */
    protected function paymentTermTypeId(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->customer?->termsPackage?->payment_term_type_id
        );
    }

    /**
     * Accessor: Get delivery term type ID from the package
     */
    protected function deliveryTermTypeId(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->customer?->termsPackage?->delivery_term_type_id
        );
    }

    /**
     * Accessor: Get shipping method type ID from the package
     */
    protected function shippingMethodTypeId(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->customer?->termsPackage?->shipping_method_type_id
        );
    }

}
