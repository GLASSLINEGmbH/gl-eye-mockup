<?php

declare(strict_types=1);

namespace Src\Domain\Users\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Src\Domain\Workspace\Entities\Workspace;

/**
 * User preferences including active workspace selection.
 *
 * This breaks the circular dependency between User and Workspace.
 *
 * @property int $id
 * @property int $user_id
 * @property int|null $active_workspace_id
 * @property array|null $preferences
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 */
class UserPreference extends Model
{
    protected $table = 'user_preferences';

    protected $fillable = [
        'user_id',
        'active_workspace_id',
        'preferences',
    ];

    protected function casts(): array
    {
        return [
            'preferences' => 'array',
            'user_id' => 'integer',
            'active_workspace_id' => 'integer',
        ];
    }

    /**
     * Get the user that owns this preference.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the active workspace.
     */
    public function activeWorkspace(): BelongsTo
    {
        return $this->belongsTo(Workspace::class, 'active_workspace_id');
    }

    /**
     * Get a preference value by key.
     */
    public function get(string $key, mixed $default = null): mixed
    {
        return data_get($this->preferences, $key, $default);
    }

    /**
     * Set a preference value by key.
     */
    public function set(string $key, mixed $value): void
    {
        $preferences = $this->preferences ?? [];
        data_set($preferences, $key, $value);
        $this->preferences = $preferences;
        $this->save();
    }
}
