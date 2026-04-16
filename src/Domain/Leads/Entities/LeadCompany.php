<?php

declare(strict_types=1);

namespace Src\Domain\Leads\Entities;

use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Src\Domain\Customers\Entities\Customer;
use Src\Domain\Leads\Factories\LeadCompanyFactory;
use Src\Domain\Leads\Observers\LeadCompanyObserver;

#[ObservedBy([LeadCompanyObserver::class])]
class LeadCompany extends Model
{
    use HasFactory;

    /**
     * Create a new factory instance for the model.
     */
    protected static function newFactory(): LeadCompanyFactory
    {
        return LeadCompanyFactory::new();
    }

    protected $table = 'lead_companies';

    protected $fillable = [
        'salesviewer_id',
        'fingerprint',
        'name',
        'street',
        'city',
        'zip',
        'state',
        'state_code',
        'country',
        'country_code',
        'country_code3',
        'region_id',
        'phone_code',
        'phone',
        'email',
        'website',
        'sector',
        'intro',
        'description',
        'xing_url',
        'linkedin_url',
        'card_url',
        'is_customer',
        'is_favorite',
        'is_competitor',
        'matched_customer_id',
        'notes',
        'place_id',
        'formatted_address',
    ];

    protected $casts = [
        'is_customer' => 'boolean',
        'is_favorite' => 'boolean',
        'is_competitor' => 'boolean',
        'matched_customer_id' => 'integer',
        'region_id' => 'integer',
    ];

    public function leads(): HasMany
    {
        return $this->hasMany(Lead::class, 'company_id');
    }

    public function region(): BelongsTo
    {
        return $this->belongsTo(\Src\Domain\Geo\Entities\Region::class, 'region_id');
    }

    public function matchedCustomer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'matched_customer_id');
    }
}
