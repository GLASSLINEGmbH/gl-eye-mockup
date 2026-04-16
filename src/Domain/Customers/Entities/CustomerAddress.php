<?php

declare(strict_types=1);

namespace Src\Domain\Customers\Entities;

use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Src\Domain\Customers\Enums\AddressType;
use Src\Domain\Customers\Observers\CustomerAddressObserver;
use Src\Domain\Territories\Entities\Region;

/**
 * Customer address entity
 * Replaces the old address_json approach with proper structured data
 */
#[ObservedBy([CustomerAddressObserver::class])]
class CustomerAddress extends Model
{
    use HasFactory;

    protected static function newFactory(): \Src\Domain\Customers\Factories\CustomerAddressFactory
    {
        return \Src\Domain\Customers\Factories\CustomerAddressFactory::new();
    }

    protected $table = 'customer_addresses';

    protected $fillable = [
        'customer_id',
        'address_type',
        'street',
        'city',
        'state',
        'postal_code',
        'country_id',
        'region_id',
        'is_default',
        'place_id',
        'formatted_address',
    ];

    protected function casts(): array
    {
        return [
            'customer_id' => 'integer',
            'country_id' => 'integer',
            'region_id' => 'integer',
            'address_type' => AddressType::class,
            'is_default' => 'boolean',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function country(): BelongsTo
    {
        return $this->belongsTo(\Src\Domain\Country\Entities\Country::class);
    }

    public function region(): BelongsTo
    {
        return $this->belongsTo(Region::class);
    }

    public function toString(): string
    {
        $parts = array_filter([
            $this->street,
            $this->city,
            $this->state,
            $this->postal_code,
        ]);

        return implode(', ', $parts);
    }
}
