<?php

declare(strict_types=1);

namespace Src\Domain\Users\Entities;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;
use Illuminate\Foundation\Auth\Access\Authorizable;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Src\Domain\Authorization\Entities\Role;
use Src\Domain\Users\Enums\UserStatus;
use Src\Domain\Users\Factories\UserFactory;
use Src\Domain\Workspace\Entities\Workspace;

/**
 * User entity.
 * Represents a user in the system with authentication, roles, and preferences.
 *
 * @property int $id
 * @property string $name
 * @property string|null $last_name
 * @property string $email
 * @property string|null $password
 * @property string|null $lang
 * @property UserStatus $status
 * @property string|null $avatar
 * @property string|null $position
 * @property \Illuminate\Support\Carbon|null $last_login_at
 * @property string|null $last_login_ip
 * @property int $login_count
 * @property \Illuminate\Support\Carbon|null $last_activity_at
 * @property string|null $phone
 * @property string|null $mobile
 * @property string|null $internal_extension
 * @property string|null $erp_id
 * @property bool $receive_notifications
 * @property array|null $notification_preferences
 * @property array|null $preferences
 * @property \Illuminate\Support\Carbon|null $last_profile_update_at
 * @property string|null $created_ip
 * @property int|null $department_id
 */
class User extends Authenticatable
{
    use Authorizable, HasFactory, Notifiable, TwoFactorAuthenticatable;

    protected $table = 'users';

    /**
     * Create a new factory instance for the model.
     */
    protected static function newFactory()
    {
        return UserFactory::new();
    }

    /**
     * Fillable properties grouped by concern.
     */
    protected $fillable = [
        // Core Identity
        'name',
        'last_name',
        'email',
        'password',

        // Profile
        'avatar',
        'position',
        'lang',
        'status',

        // Contact
        'phone',
        'mobile',
        'internal_extension',

        // Activity (read-only, but included for completeness)
        'last_login_at',
        'last_login_ip',
        'login_count',
        'last_activity_at',

        // Preferences
        'receive_notifications',
        'notification_preferences',
        'preferences',

        // ERP
        'erp_id',

        // Relationships
        'department_id',

        // Metadata
        'created_ip',
        'last_profile_update_at',
    ];

    protected $hidden = ['password', 'remember_token'];

    /**
     * Casts grouped by type.
     */
    protected function casts(): array
    {
        return [
            // Authentication
            'email_verified_at' => 'datetime',
            'password' => 'hashed',

            // Profile
            'status' => UserStatus::class,
            'avatar' => 'string',

            // Activity
            'last_login_at' => 'datetime',
            'last_activity_at' => 'datetime',
            'last_profile_update_at' => 'datetime',

            // Preferences
            'notification_preferences' => 'array',
            'preferences' => 'array',

            // Booleans
            'receive_notifications' => 'boolean',

            // Integers
            'login_count' => 'integer',
            'department_id' => 'integer',
        ];
    }

    // ─────────────────────────────────────────────────────────────────────────────
    // RELATIONSHIPS
    // ─────────────────────────────────────────────────────────────────────────────

    /**
     * Get the user's roles.
     */
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(
            Role::class,
            'user_roles',
            'user_id',
            'role_id'
        )->withTimestamps();
    }

    /**
     * Get the user's assigned workspaces.
     */
    public function workspaces(): BelongsToMany
    {
        return $this->belongsToMany(
            Workspace::class,
            'user_workspace',
            'user_id',
            'workspace_id'
        )->withTimestamps()->select('workspaces.*');
    }

    /**
     * Get the user's assigned territories (regions).
     */
    public function territories(): BelongsToMany
    {
        return $this->belongsToMany(
            \Src\Domain\Geo\Entities\Region::class,
            'user_territories',
            'user_id',
            'region_id'
        )->withPivot('assigned_by', 'assigned_at');
    }

    /**
     * Get the user's preferences (including active workspace).
     */
    public function preference(): HasOne
    {
        return $this->hasOne(UserPreference::class);
    }

    /**
     * Get the user's active workspace through preferences.
     */
    public function activeWorkspace(): HasOneThrough
    {
        return $this->hasOneThrough(
            Workspace::class,
            UserPreference::class,
            'user_id',              // Foreign key on user_preferences
            'id',                   // Foreign key on workspaces
            'id',                   // Local key on users
            'active_workspace_id'   // Local key on user_preferences
        );
    }

    /**
     * Get the user's department.
     *
     * Note: Department entity doesn't exist yet.
     * TODO: Implement when Department module is created.
     */
    // public function department(): BelongsTo
    // {
    //     return $this->belongsTo(Department::class, 'department_id');
    // }

    // ─────────────────────────────────────────────────────────────────────────────
    // SCOPES
    // ─────────────────────────────────────────────────────────────────────────────

    /**
     * Scope a query to only include active users.
     */
    public function scopeActive($query)
    {
        return $query->where('status', UserStatus::Active);
    }

    /**
     * Scope a query to only include inactive users.
     */
    public function scopeInactive($query)
    {
        return $query->where('status', UserStatus::Inactive);
    }

    /**
     * Scope a query to only include sales representatives.
     */
    public function scopeSales($query)
    {
        return $query->whereHas('roles', fn ($q) => $q->whereIn('name', ['Sales Representative', 'External Sales Representative']));
    }

    /**
     * Scope a query to filter by department.
     */
    public function scopeByDepartment($query, int $departmentId)
    {
        return $query->where('department_id', $departmentId);
    }

    /**
     * Scope a query to filter by role name.
     */
    public function scopeByRole($query, string $roleName)
    {
        return $query->whereHas('roles', fn ($q) => $q->where('name', $roleName));
    }

    /**
     * Scope a query to search by name, email, or position.
     */
    public function scopeSearch($query, string $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
                ->orWhere('last_name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhere('position', 'like', "%{$search}%");
        });
    }

    // ─────────────────────────────────────────────────────────────────────────────
    // BUSINESS LOGIC METHODS
    // ─────────────────────────────────────────────────────────────────────────────

    /**
     * Check if user has a specific role.
     */
    public function hasRole(string $roleName): bool
    {
        return $this->roles()->where('name', $roleName)->exists();
    }

    /**
     * Check if user has any of the given roles.
     */
    public function hasAnyRole(array $roles): bool
    {
        return $this->roles()->whereIn('name', $roles)->exists();
    }

    /**
     * Check if user is a sales representative (internal or external).
     */
    public function isSales(): bool
    {
        return $this->hasAnyRole(['Sales Representative', 'External Sales Representative']);
    }

    /**
     * Check if user is an external sales representative.
     */
    public function isExternalSales(): bool
    {
        return $this->hasRole('External Sales Representative');
    }

    /**
     * Get user locale with validation and fallback.
     */
    public function locale(?array $supported = null, ?string $fallback = null): string
    {
        // 1) read from DB column `lang`
        $code = strtolower(trim((string) $this->lang));

        // 2) config-driven allowlist + fallback
        $supported = $supported ?: config('app.supported_locales', ['de', 'en', 'ro', 'pl', 'bg', 'ru', 'fr', 'cs', 'it', 'ka']);
        $fallback = $fallback ?: config('app.fallback_locale', 'de');

        // 3) if empty, fall back to current app locale or configured fallback
        if ($code === '') {
            $code = strtolower(app()->getLocale() ?: $fallback);
        }

        // 4) normalize variants like 'de-DE' or 'en_GB' -> 'de' / 'en'
        $code = str_replace('_', '-', $code);
        if (str_contains($code, '-')) {
            $code = explode('-', $code)[0];
        }

        // 5) validate against supported locales
        if (! in_array($code, $supported, true)) {
            $code = $fallback;
        }

        return $code;
    }

    /**
     * Get the active workspace ID for this user.
     */
    public function getActiveWorkspaceId(): ?int
    {
        return $this->preference?->active_workspace_id;
    }

    /**
     * Set the active workspace ID for this user.
     */
    public function setActiveWorkspaceId(?int $workspaceId): void
    {
        if ($workspaceId !== null) {
            $this->setActiveWorkspace($workspaceId);
        }
    }

    /**
     * Set the active workspace for this user.
     */
    public function setActiveWorkspace(int $workspaceId): void
    {
        $this->preference()->updateOrCreate(
            ['user_id' => $this->id],
            ['active_workspace_id' => $workspaceId]
        );
    }

    /**
     * Get user preference for a specific workspace.
     */
    public function getPreferenceForWorkspace(int $workspaceId, string $key): mixed
    {
        $preferences = $this->preferences ?? [];
        $workspaceDefaults = $preferences['workspace_defaults'] ?? [];
        $workspacePrefs = $workspaceDefaults[$workspaceId] ?? [];

        return $workspacePrefs[$key] ?? null;
    }

    /**
     * Set user preference for a specific workspace.
     */
    public function setPreferenceForWorkspace(int $workspaceId, string $key, mixed $value): void
    {
        $preferences = $this->preferences ?? [];
        $preferences['workspace_defaults'][$workspaceId][$key] = $value;
        $this->preferences = $preferences;
    }

    /**
     * Get all workspace preferences for this user.
     */
    public function getWorkspacePreferences(): array
    {
        return $this->preferences['workspace_defaults'] ?? [];
    }

    // ─────────────────────────────────────────────────────────────────────────────
    // ACCESSORS
    // ─────────────────────────────────────────────────────────────────────────────

    /**
     * Accessor so you can use $user->locale as a property.
     */
    public function getLocaleAttribute(): string
    {
        return $this->locale();
    }

    /**
     * Get the user's full name.
     */
    public function getFullNameAttribute(): string
    {
        return trim("{$this->name} {$this->last_name}");
    }

    /**
     * Get the user's avatar URL with fallback.
     */
    public function getAvatarUrlAttribute(): string
    {
        if ($this->avatar) {
            // If it's already a full URL, return as is
            if (str_starts_with($this->avatar, 'http')) {
                return $this->avatar;
            }

            // Use Storage facade to generate the correct URL for public disk
            return \Illuminate\Support\Facades\Storage::disk('public')->url($this->avatar);
        }
        $n = urlencode($this->full_name ?: $this->email);

        return "https://ui-avatars.com/api/?name={$n}&background=0D8ABC&color=fff&size=256";
    }

    /**
     * Get the list of workspace IDs the user is allowed to access.
     */
    public function getAllowedWorkspaceIds(): array
    {
        // Super Admins (or users with wildcard permission) can access all workspaces
        if ($this->can('*')) {
            return \Src\Domain\Workspace\Entities\Workspace::pluck('id')->toArray();
        }

        return $this->workspaces()->pluck('workspaces.id')->toArray();
    }

    /**
     * Check if user has access to a specific workspace.
     */
    public function hasWorkspaceAccess(int $workspaceId): bool
    {
        // Super admins have access to all workspaces
        if ($this->can('*')) {
            return true;
        }

        return in_array($workspaceId, $this->getAllowedWorkspaceIds());
    }

    /**
     * Get the current active workspace ID (alias for getActiveWorkspaceId).
     */
    public function getCurrentWorkspaceIdAttribute(): ?int
    {
        return $this->getActiveWorkspaceId();
    }

    /**
     * Get the active workspace ID attribute.
     */
    public function getActiveWorkspaceIdAttribute(): ?int
    {
        return $this->getActiveWorkspaceId();
    }
}
