<?php

declare(strict_types=1);

namespace Src\Domain\Leads\Policies;

use Illuminate\Auth\Access\HandlesAuthorization;
use Src\Domain\Leads\Entities\Lead;
use Src\Domain\Users\Entities\User;

class LeadPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('leads.view-any');
    }

    public function view(User $user, Lead $lead): bool
    {
        if ($user->hasPermissionTo('leads.view_all')) {
            return true;
        }

        return $user->id === $lead->assigned_to_user_id;
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('leads.create');
    }

    public function update(User $user, Lead $lead): bool
    {
        if ($user->hasPermissionTo('leads.edit_all')) {
            return true;
        }

        return $user->id === $lead->assigned_to_user_id;
    }

    public function delete(User $user, Lead $lead): bool
    {
        return $user->hasPermissionTo('leads.delete');
    }
}
