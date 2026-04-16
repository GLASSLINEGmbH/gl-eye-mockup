<?php

declare(strict_types=1);

namespace Src\Application\Users\Queries\GetUserInviteInitialData;

use Src\Application\Bus\Query;

/**
 * Query to retrieve initial data for user invitation form.
 *
 * Fetches statistics, available roles, positions, workspaces, departments, and configuration.
 */
final readonly class GetUserInviteInitialDataQuery extends Query
{
    public function __construct()
    {
        // No parameters needed - fetches all metadata for the invite form
    }
}
