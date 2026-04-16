<?php

declare(strict_types=1);

namespace Src\Domain\Calendar\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Src\Domain\Calendar\Enums\ParticipantRole;
use Src\Domain\Calendar\Enums\ParticipantStatus;
use Src\Domain\Customers\Entities\Customer;
use Src\Domain\Leads\Entities\Lead;
use Src\Domain\Users\Entities\User;

/**
 * CalendarEventParticipant - Polymorphic pivot for event participants.
 *
 * @property int $id
 * @property int $calendar_event_id
 * @property string $participant_type
 * @property int $participant_id
 * @property ParticipantRole $role
 * @property ParticipantStatus $status
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 */
class CalendarEventParticipant extends Model
{
    protected $table = 'calendar_event_participants';

    protected $fillable = [
        'calendar_event_id',
        'participant_type',
        'participant_id',
        'role',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'calendar_event_id' => 'integer',
            'participant_id' => 'integer',
            'role' => ParticipantRole::class,
            'status' => ParticipantStatus::class,
        ];
    }

    // -------------------------------------------------------------------------
    // Relationships
    // -------------------------------------------------------------------------

    /**
     * Get the parent calendar event.
     */
    public function calendarEvent(): BelongsTo
    {
        return $this->belongsTo(CalendarEvent::class);
    }

    /**
     * Get the participant (User, Customer, or Lead).
     */
    public function participant(): MorphTo
    {
        return $this->morphTo();
    }

    // -------------------------------------------------------------------------
    // Helper Methods
    // -------------------------------------------------------------------------

    /**
     * Check if participant is a user.
     */
    public function isUser(): bool
    {
        return $this->participant_type === User::class;
    }

    /**
     * Check if participant is a customer.
     */
    public function isCustomer(): bool
    {
        return $this->participant_type === Customer::class;
    }

    /**
     * Check if participant is a lead.
     */
    public function isLead(): bool
    {
        return $this->participant_type === Lead::class;
    }

    /**
     * Get participant display name.
     */
    public function getDisplayName(): string
    {
        $participant = $this->participant;

        if (! $participant) {
            return 'Unknown';
        }

        if ($this->isUser()) {
            return $participant->name ?? $participant->email ?? 'User';
        }

        if ($this->isCustomer()) {
            return $participant->display_name ?? $participant->name ?? 'Unknown';
        }

        if ($this->isLead()) {
            // Lead has contact_name as string and company as relationship
            return $participant->contact_name ?? $participant->company?->name ?? 'Unknown';
        }

        return 'Unknown';
    }

    /**
     * Mark as accepted.
     */
    public function accept(): void
    {
        $this->status = ParticipantStatus::Accepted;
        $this->save();
    }

    /**
     * Mark as declined.
     */
    public function decline(): void
    {
        $this->status = ParticipantStatus::Declined;
        $this->save();
    }
}
