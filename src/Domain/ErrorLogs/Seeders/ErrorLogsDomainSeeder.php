<?php

declare(strict_types=1);

namespace Src\Domain\ErrorLogs\Seeders;

use Illuminate\Database\Seeder;
use Src\Domain\Authorization\Services\PermissionService;

/**
 * Seeder to add error-logs permission for Super Admin.
 */
class ErrorLogsDomainSeeder extends Seeder
{
    public function run(): void
    {
        $permissionService = app(PermissionService::class);

        $this->command->info('Syncing error-logs permission to database...');
        $permissionService->syncPermissionsToDatabase();

        $this->command->info('✅ Error logs permission synced. Super Admin now has access.');
    }
}
