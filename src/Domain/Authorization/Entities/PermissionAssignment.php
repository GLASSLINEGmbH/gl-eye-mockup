<?php

declare(strict_types=1);

namespace Src\Domain\Authorization\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Src\Domain\Authorization\Enums\AssignmentType;

/**
 * PermissionAssignment entity - represents a permission grant/denial for a role, department, or user.
 *
 * @property int $id
 * @property int $permission_id
 * @property string $assignable_type
 * @property int $assignable_id
 * @property bool $granted
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 */
class PermissionAssignment extends Model
{
    protected $table = 'permission_assignments';

    protected $fillable = [
        'permission_id',
        'assignable_type',
        'assignable_id',
        'granted',
    ];

    protected function casts(): array
    {
        return [
            'granted' => 'boolean',
            'permission_id' => 'integer',
            'assignable_id' => 'integer',
        ];
    }

    public function permission(): BelongsTo
    {
        return $this->belongsTo(Permission::class, 'permission_id');
    }

    /**
     * Check if this assignment grants the permission.
     */
    public function isGranted(): bool
    {
        return $this->granted;
    }

    /**
     * Check if this assignment denies the permission.
     */
    public function isDenied(): bool
    {
        return ! $this->granted;
    }

    /**
     * Get the assignment type as enum.
     */
    public function getAssignmentTypeEnum(): AssignmentType
    {
        return AssignmentType::from($this->assignable_type);
    }
}
