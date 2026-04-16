<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Src\Application\Authorization\Services\PolicySyncService;

class SyncPermissions extends Command
{
    protected $signature = 'permissions:sync';

    protected $description = 'Sync permissions from discovered policies into the database';

    public function __construct(
        private readonly PolicySyncService $policySyncService
    ) {
        parent::__construct();
    }

    public function handle(): int
    {
        $this->info('Discovering policies...');

        $result = $this->policySyncService->syncPermissions();

        $this->info("Synced {$result['synced']} permissions from ".count($result['policies']).' policies.');

        foreach ($result['policies'] as $model => $policy) {
            $this->line('  - '.class_basename($model).' → '.class_basename($policy));
        }

        $this->newLine();
        $this->info('✓ Permissions synchronized successfully!');

        return self::SUCCESS;
    }
}
