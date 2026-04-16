<?php

declare(strict_types=1);

namespace Src\Domain\Calendar\Entities;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Src\Domain\Calendar\Enums\EventSource;
use Src\Domain\Calendar\Enums\EventStatus;
use Src\Domain\Calendar\Enums\EventType;
use Src\Domain\Calendar\Enums\RecurrencePattern;
use Src\Domain\Calendar\Factories\CalendarEventFactory;
use Src\Domain\Customers\Entities\Customer;
use Src\Domain\Leads\Entities\Lead;
use Src\Domain\Shared\Traits\HasWorkspaceScope;
use Src\Domain\Users\Entities\User;
use Src\Domain\Workspace\Entities\Workspace;

/**
 * CalendarEvent entity.
 *
 * @property int $id
 * @property string $title
 * @property string|null $description
 * @property string|null $location
 * @property \Illuminate\Support\Carbon $starts_at
 * @property \Illuminate\Support\Carbon $ends_at
 * @property bool $all_day
 * @property string|null $color
 * @property EventStatus $status
 * @property EventType $event_type
 * @property string|null $custom_type_label
 * @property EventSource $source_type
 * @property int|null $source_id
 * @property RecurrencePattern $recurrence_pattern
 * @property \Illuminate\Support\Carbon|null $recurrence_end_date
 * @property int|null $parent_event_id
 * @property int $created_by
 * @property int $workspace_id
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 */
class CalendarEvent extends Model
{
    use HasFactory;
    use HasWorkspaceScope;

    protected $table = 'calendar_events';

    protected $fillable = [
        'title',
        'description',
        'location',
        'starts_at',
        'ends_at',
        'all_day',
        'color',
        'status',
        'event_type',
        'custom_type_label',
        'source_type',
        'source_id',
        'recurrence_pattern',
        'recurrence_end_date',
        'parent_event_id',
        'created_by',
        'workspace_id',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'all_day' => 'boolean',
            'status' => EventStatus::class,
            'event_type' => EventType::class,
            'source_type' => EventSource::class,
            'recurrence_pattern' => RecurrencePattern::class,
            'recurrence_end_date' => 'date',
            'parent_event_id' => 'integer',
            'created_by' => 'integer',
            'workspace_id' => 'integer',
            'source_id' => 'integer',
        ];
    }

    protected static function newFactory(): CalendarEventFactory
    {
        return CalendarEventFactory::new();
    }

    // -------------------------------------------------------------------------
    // Relationships
    // -------------------------------------------------------------------------

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function workspace(): BelongsTo
    {
        return $this->belongsTo(Workspace::class);
    }

    public function parentEvent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_event_id');
    }

    public function childEvents(): HasMany
    {
        return $this->hasMany(self::class, 'parent_event_id');
    }

    public function participants(): HasMany
    {
        return $this->hasMany(CalendarEventParticipant::class);
    }

    // -------------------------------------------------------------------------
    // Filtered Participant Relationships
    // -------------------------------------------------------------------------

    public function userParticipants(): HasMany
    {
        return $this->participants()->where('participant_type', User::class);
    }

    public function customerParticipants(): HasMany
    {
        return $this->participants()->where('participant_type', Customer::class);
    }

    public function leadParticipants(): HasMany
    {
        return $this->participants()->where('participant_type', Lead::class);
    }

    // -------------------------------------------------------------------------
    // Scopes
    // -------------------------------------------------------------------------

    /**
     * Scope events visible to a user (participant OR admin).
     */
    public function scopeForUser($query, User $user)
    {
        // Admins see all
        if ($user->hasAnyRole(['admin', 'super_admin'])) {
            return $query;
        }

        return $query->where(function ($q) use ($user) {
            // Creator sees own events
            $q->where('created_by', $user->id)
                // Or user is a participant
                ->orWhereHas('participants', function ($pq) use ($user) {
                    $pq->where('participant_type', User::class)
                        ->where('participant_id', $user->id);
                });
        });
    }

    /**
     * Scope events in a date range.
     */
    public function scopeInDateRange($query, $startDate, $endDate)
    {
        return $query->where(function ($q) use ($startDate, $endDate) {
            $q->whereBetween('starts_at', [$startDate, $endDate])
                ->orWhereBetween('ends_at', [$startDate, $endDate])
                ->orWhere(function ($qq) use ($startDate, $endDate) {
                    $qq->where('starts_at', '<=', $startDate)
                        ->where('ends_at', '>=', $endDate);
                });
        });
    }

    /**
     * Scope upcoming events (from now).
     */
    public function scopeUpcoming($query)
    {
        return $query->where('starts_at', '>=', now())
            ->orderBy('starts_at', 'asc');
    }

    /**
     * Scope by event type.
     */
    public function scopeOfType($query, EventType $type)
    {
        return $query->where('event_type', $type);
    }

    // -------------------------------------------------------------------------
    // Business Logic Methods
    // -------------------------------------------------------------------------

    /**
     * Check if event was created by given user.
     */
    public function isOwnedBy(User $user): bool
    {
        return $this->created_by === $user->id;
    }

    /**
     * Check if event can be edited by given user.
     */
    public function canBeEditedBy(User $user): bool
    {
        // Only creator or admin can edit
        if ($user->hasAnyRole(['admin', 'super_admin'])) {
            return true;
        }

        return $this->isOwnedBy($user);
    }

    /**
     * Check if this event was auto-created from a visit.
     */
    public function isFromVisit(): bool
    {
        return $this->source_type === EventSource::VisitAuto;
    }

    /**
     * Check if this is a recurring event.
     */
    public function isRecurring(): bool
    {
        return $this->recurrence_pattern !== RecurrencePattern::None;
    }

    /**
     * Get the effective color (custom or type default).
     */
    public function getEffectiveColor(): string
    {
        return $this->color ?? $this->event_type->color();
    }

    /**
     * Add a user as participant.
     */
    public function addUserParticipant(User $user, string $role = 'other', string $status = 'pending'): CalendarEventParticipant
    {
        return $this->participants()->create([
            'participant_type' => User::class,
            'participant_id' => $user->id,
            'role' => $role,
            'status' => $status,
        ]);
    }

    /**
     * Add a customer as participant.
     */
    public function addCustomerParticipant(Customer $customer, string $status = 'pending'): CalendarEventParticipant
    {
        return $this->participants()->create([
            'participant_type' => Customer::class,
            'participant_id' => $customer->id,
            'role' => 'customer',
            'status' => $status,
        ]);
    }

    /**
     * Add a lead as participant.
     */
    public function addLeadParticipant(Lead $lead, string $status = 'pending'): CalendarEventParticipant
    {
        return $this->participants()->create([
            'participant_type' => Lead::class,
            'participant_id' => $lead->id,
            'role' => 'lead',
            'status' => $status,
        ]);
    }
}
