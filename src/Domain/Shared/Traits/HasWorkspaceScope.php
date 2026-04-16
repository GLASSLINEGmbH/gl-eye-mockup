<?php

declare(strict_types=1);

namespace Src\Domain\Shared\Traits;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

trait HasWorkspaceScope
{
    /**
     * Boot the workspace scope trait.
     */
    public static function bootHasWorkspaceScope(): void
    {
        static::addGlobalScope('workspace', function (Builder $builder) {
            $user = auth()->user();

            // If not logged in (e.g. console/guests), or super admin, don't restrict
            if (! $user || $user->can('*')) {
                return;
            }

            $allowedIds = $user->getAllowedWorkspaceIds();
            $builder->whereIn($builder->getQuery()->from.'.workspace_id', $allowedIds);
        });
    }

    /**
     * Get the workspace that owns this model.
     */
    public function workspace()
    {
        return $this->belongsTo(\Src\Domain\Workspace\Entities\Workspace::class, 'workspace_id');
    }

    /**
     * Scope a query to only include models associated with a given workspace.
     */
    public function scopeByWorkspace(Builder $query, ?int $workspaceId): Builder
    {
        if ($workspaceId === null) {
            return $query;
        }

        return $query->where($query->getQuery()->from.'.workspace_id', $workspaceId);
    }
}
