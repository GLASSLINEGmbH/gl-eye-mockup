<?php

declare(strict_types=1);

namespace Src\Domain\Leads\Entities;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Src\Domain\Leads\Enums\LeadPriority;
use Src\Domain\Leads\Enums\LeadStatus;
use Src\Domain\Leads\Factories\LeadFactory;
use Src\Domain\Shared\Traits\HasWorkspaceScope;
use Src\Domain\Users\Entities\User;

class Lead extends Model
{
    use HasFactory, HasWorkspaceScope;

    /**
     * Create a new factory instance for the model.
     */
    protected static function newFactory(): LeadFactory
    {
        return LeadFactory::new();
    }

    protected $table = 'leads';

    protected $fillable = [
        'workspace_id',
        'lead_source_id',
        'company_id',
        'contact_name',
        'contact_email',
        'contact_phone',
        'status',
        'priority',
        'is_blocked',
        'block_reason',
        'assigned_to_user_id',
        'assigned_at',
        'first_contacted_at',
        'is_converted',
        'manually_created',
        'imported_at',
        'plz_data',
        'matched_customer_id',
    ];

    protected $casts = [
        'workspace_id' => 'integer',
        'lead_source_id' => 'integer',
        'company_id' => 'integer',
        'assigned_to_user_id' => 'integer',
        'status' => LeadStatus::class,
        'priority' => LeadPriority::class,
        'is_blocked' => 'boolean',
        'is_converted' => 'boolean',
        'manually_created' => 'boolean',
        'assigned_at' => 'datetime',
        'first_contacted_at' => 'datetime',
        'imported_at' => 'datetime',
        'plz_data' => 'array',
        'matched_customer_id' => 'integer',
    ];

    // Relationships

    public function leadSource(): BelongsTo
    {
        return $this->belongsTo(LeadSource::class);
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(LeadCompany::class);
    }

    public function assignedTo(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to_user_id');
    }

    public function assignedUsers(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(User::class, 'lead_user')
            ->withTimestamps();
    }

    public function sessions(): HasMany
    {
        return $this->hasMany(LeadSession::class);
    }

    public function mapData(): HasOne
    {
        return $this->hasOne(LeadMapData::class);
    }

    public function activities(): HasMany
    {
        return $this->hasMany(LeadActivity::class);
    }

    public function notes(): HasMany
    {
        return $this->hasMany(LeadNote::class);
    }

    public function files(): HasMany
    {
        return $this->hasMany(LeadFile::class);
    }

    public function reminders(): HasMany
    {
        return $this->hasMany(LeadReminder::class);
    }

    public function interaction(): HasOne
    {
        return $this->hasOne(LeadInteraction::class);
    }

    // Business Logic

    public function isNew(): bool
    {
        return $this->status === LeadStatus::NEW;
    }

    public function isAssigned(): bool
    {
        return ! is_null($this->assigned_to_user_id);
    }

    public function assignTo(User $user): void
    {
        $this->assigned_to_user_id = $user->id;
        $this->assigned_at = now();
        $this->save();
    }
}
