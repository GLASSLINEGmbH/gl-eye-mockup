<?php

declare(strict_types=1);

namespace Src\Domain\ErrorLogs\Policies;

use Src\Domain\ErrorLogs\Entities\ErrorLog;
use Src\Domain\Users\Entities\User;

/**
 * Policy for ErrorLog authorization.
 * Only Super Admin and Admin roles have access.
 */
class ErrorLogPolicy
{
    /**
     * Determine if the user can view any error logs.
     */
    public function viewAny(User $user): bool
    {
        return $this->isSuperAdmin($user);
    }

    /**
     * Determine if the user can view the error log.
     */
    public function view(User $user, ErrorLog $errorLog): bool
    {
        return $this->isSuperAdmin($user);
    }

    /**
     * Determine if the user can update the error log (change status, add notes).
     */
    public function update(User $user, ErrorLog $errorLog): bool
    {
        return $this->isSuperAdmin($user);
    }

    /**
     * Determine if the user can delete error logs (purge).
     */
    public function delete(User $user): bool
    {
        return $this->isSuperAdmin($user);
    }

    /**
     * Determine if the user can export error logs.
     */
    public function export(User $user): bool
    {
        return $this->isSuperAdmin($user);
    }

    /**
     * Check if user has Super Admin role.
     */
    private function isSuperAdmin(User $user): bool
    {
        return $user->hasRole('Super Admin');
    }
}
