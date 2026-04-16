<?php

declare(strict_types=1);

namespace Src\Domain\Customers\Entities;

use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Src\Domain\Customers\Enums\CustomerStatus;
use Src\Domain\Customers\Enums\Salutation;
use Src\Domain\Customers\Factories\CustomerFactory;
use Src\Domain\Customers\Observers\CustomerObserver;
use Src\Domain\Maps\Entities\CustomerMapData;
use Src\Domain\Shared\Traits\HasWorkspaceScope;

/**
 * Customer entity - Core customer data only
 * Related data moved to separate entities (addresses, preferences, assignments, metrics)
 */
#[ObservedBy([CustomerObserver::class])]
class Customer extends Model
{
    use HasFactory, HasWorkspaceScope, SoftDeletes;

    protected $table = 'customers';

    protected $fillable = [
        'workspace_id',
        'customer_type_id',
        'industry_id',
        'country_id',
        'payment_term_type_id',
        'delivery_term_type_id',
        'shipping_method_type_id',
        'email',
        'name',
        'company',
        'salutation',
        'phone',
        'mobile',
        'fax',
        'website',
        'tax_number',
        'vat_number',
        'vat_id_number',
        'message',
        'status',
        'lead_id',
        'discounts',
    ];

    protected $appends = [
        'display_name',
        'full_name',
    ];

    protected function casts(): array
    {
        return [
            'workspace_id' => 'integer',
            'customer_type_id' => 'integer',
            'industry_id' => 'integer',
            'country_id' => 'integer',
            'lead_id' => 'integer',
            'status' => CustomerStatus::class,
            'salutation' => Salutation::class,
            'discounts' => 'array',
        ];
    }

    protected static function newFactory(): CustomerFactory
    {
        return CustomerFactory::new();
    }

    // Relationships
    // Relationship handled by HasWorkspaceScope trait

    public function customerType(): BelongsTo
    {
        return $this->belongsTo(CustomerType::class);
    }

    public function industry(): BelongsTo
    {
        return $this->belongsTo(Industry::class);
    }

    public function mapData(): HasOne
    {
        return $this->hasOne(CustomerMapData::class);
    }

    public function country(): BelongsTo
    {
        return $this->belongsTo(\Src\Domain\Country\Entities\Country::class);
    }

    public function paymentTermType(): BelongsTo
    {
        return $this->belongsTo(PaymentTermType::class);
    }

    public function deliveryTermType(): BelongsTo
    {
        return $this->belongsTo(DeliveryTermType::class);
    }

    public function shippingMethodType(): BelongsTo
    {
        return $this->belongsTo(ShippingMethodType::class);
    }

    public function addresses(): HasMany
    {
        return $this->hasMany(CustomerAddress::class);
    }

    public function preference(): HasOne
    {
        return $this->hasOne(CustomerPreference::class);
    }

    public function assignment(): HasOne
    {
        return $this->hasOne(CustomerAssignment::class);
    }

    public function metrics(): HasOne
    {
        return $this->hasOne(CustomerMetric::class);
    }

    public function contactPersons(): HasMany
    {
        return $this->hasMany(CustomerContactPerson::class);
    }

    public function bankAccounts(): HasMany
    {
        return $this->hasMany(CustomerBankAccount::class);
    }

    public function yearlyRevenues(): HasMany
    {
        return $this->hasMany(CustomerYearlyRevenue::class);
    }

    public function regions()
    {
        return $this->belongsToMany(
            \Src\Domain\Geo\Entities\Region::class,
            'customer_regions',
            'customer_id',
            'region_id'
        )->withTimestamps();
    }

    // Business logic methods
    public function displayName(): string
    {
        if ($this->company && $this->name) {
            // If name and company are the same, just show one
            if ($this->name === $this->company) {
                return $this->name;
            }

            return $this->name.' ('.$this->company.')';
        }

        return $this->name ?: $this->company ?: $this->email ?: '';
    }

    public function fullName(): string
    {
        return $this->name ?: $this->company ?: $this->email ?: '';
    }

    public function activate(): void
    {
        $this->status = CustomerStatus::Active;
        $this->save();

        event(new \Src\Domain\Customers\Events\CustomerActivated($this->id));
    }

    public function deactivate(): void
    {
        $this->status = CustomerStatus::Inactive;
        $this->save();

        event(new \Src\Domain\Customers\Events\CustomerDeactivated($this->id));
    }

    public function archive(): void
    {
        $this->status = CustomerStatus::Archived;
        $this->save();
    }

    public function isActive(): bool
    {
        return $this->status === CustomerStatus::Active;
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', CustomerStatus::Active);
    }

    // Scope handled by HasWorkspaceScope trait or can be kept as alias
    public function scopeByWorkspace($query, int $workspaceId)
    {
        return $query->withoutGlobalScope('workspace')->where('workspace_id', $workspaceId);
    }

    public function scopeByType($query, int $customerTypeId)
    {
        return $query->where('customer_type_id', $customerTypeId);
    }

    public function scopeByIndustry($query, int $industryId)
    {
        return $query->where('industry_id', $industryId);
    }

    // Accessor for backward compatibility
    public function getDisplayNameAttribute(): string
    {
        return $this->displayName();
    }

    public function getFullNameAttribute(): string
    {
        return $this->fullName();
    }
}
