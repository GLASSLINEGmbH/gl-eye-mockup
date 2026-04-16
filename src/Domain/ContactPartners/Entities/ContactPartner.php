<?php

declare(strict_types=1);

namespace Src\Domain\ContactPartners\Entities;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use Src\Domain\ContactPartners\Factories\ContactPartnerFactory;
use Src\Domain\Shared\Traits\HasWorkspaceScope;
use Src\Domain\Users\Entities\User;
use Src\Domain\Workspace\Entities\Workspace;

/**
 * ContactPartner entity.
 * Represents a contact person from Glassline who can appear on offers.
 *
 * @property int $id
 * @property string $name
 * @property int $workspace_id
 * @property string|null $title
 * @property string|null $phone
 * @property string|null $email
 * @property string|null $fax
 * @property string|null $image_path
 * @property int|null $user_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
class ContactPartner extends Model
{
    use HasFactory, HasWorkspaceScope;

    protected $table = 'contact_partners';

    protected $fillable = [
        'name',
        'workspace_id',
        'title',
        'phone',
        'email',
        'fax',
        'image_path',
        'user_id',
    ];

    protected function casts(): array
    {
        return [
            'workspace_id' => 'integer',
            'user_id' => 'integer',
        ];
    }

    protected $appends = ['imageUrl'];

    protected static function newFactory(): ContactPartnerFactory
    {
        return ContactPartnerFactory::new();
    }

    // ─────────────────────────────────────────────────────────────────────────────
    // RELATIONSHIPS
    // ─────────────────────────────────────────────────────────────────────────────

    /**
     * Get the workspace this contact partner belongs to.
     */
    // Relationship handled by HasWorkspaceScope trait

    /**
     * Get the user associated with this contact partner (optional).
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // ─────────────────────────────────────────────────────────────────────────────
    // BUSINESS LOGIC METHODS
    // ─────────────────────────────────────────────────────────────────────────────

    /**
     * Get the full display name (name + title if available).
     */
    public function getDisplayNameAttribute(): string
    {
        if ($this->title) {
            return "{$this->title} {$this->name}";
        }

        return $this->name;
    }

    /**
     * Get the image URL with fallback.
     */
    public function getImageUrlAttribute(): ?string
    {
        if (! $this->image_path) {
            return null;
        }

        // If it's already a full URL, return as is
        if (str_starts_with($this->image_path, 'http')) {
            return $this->image_path;
        }

        // Use asset helper to generate the correct URL for public disk storage
        return asset('storage/'.$this->image_path);
    }
}
