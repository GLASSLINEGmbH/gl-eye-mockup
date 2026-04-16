<?php

declare(strict_types=1);

namespace Src\Domain\Authorization\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Permission entity - represents a specific permission in the system.
 *
 * @property int $id
 * @property string $resource
 * @property string $action
 * @property string|null $description
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 */
class Permission extends Model
{
    use \Illuminate\Database\Eloquent\Factories\HasFactory;

    protected static function newFactory()
    {
        return \Src\Domain\Authorization\Factories\PermissionFactory::new();
    }

    protected $table = 'permissions';

    protected $fillable = [
        'resource',
        'action',
        'description',
    ];

    public function assignments(): HasMany
    {
        return $this->hasMany(PermissionAssignment::class, 'permission_id');
    }

    /**
     * Get unique permission key (e.g., "Product.create").
     */
    public function key(): string
    {
        return "{$this->resource}.{$this->action}";
    }

    /**
     * Accessor for key attribute.
     */
    public function getKeyAttribute(): string
    {
        return $this->key();
    }
}
