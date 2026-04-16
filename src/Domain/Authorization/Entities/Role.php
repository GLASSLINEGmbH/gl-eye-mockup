<?php

declare(strict_types=1);

namespace Src\Domain\Authorization\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Role entity - represents a user role in the authorization system.
 *
 * @property int $id
 * @property string $name
 * @property string|null $description
 * @property bool $is_system
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 */
class Role extends Model
{
    protected $table = 'roles';

    protected $fillable = [
        'name',
        'description',
        'is_system',
    ];

    protected function casts(): array
    {
        return [
            'is_system' => 'boolean',
        ];
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(
            \App\Models\User::class,
            'user_roles',
            'role_id',
            'user_id'
        )->withTimestamps();
    }

    public function permissionAssignments(): HasMany
    {
        return $this->hasMany(PermissionAssignment::class, 'assignable_id')
            ->where('assignable_type', 'role');
    }

    /**
     * Check if this is a system role (cannot be deleted/renamed).
     */
    public function isSystem(): bool
    {
        return $this->is_system;
    }

    /**
     * Rename the role.
     *
     * @throws \DomainException if role is a system role
     */
    public function rename(string $name): void
    {
        if ($this->isSystem()) {
            throw new \DomainException('Cannot rename a system role.');
        }

        $this->name = $name;
    }
}
