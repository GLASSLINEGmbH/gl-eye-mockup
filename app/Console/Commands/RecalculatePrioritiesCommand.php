<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Src\Domain\Leads\Entities\Lead;
use Src\Domain\Leads\Services\LeadPriorityCalculator;

class RecalculatePrioritiesCommand extends Command
{
    protected $signature = 'leads:recalculate-priorities {--dry-run}';

    protected $description = 'Recalculate lead priorities based on session stats';

    public function handle(LeadPriorityCalculator $calculator)
    {
        $dryRun = $this->option('dry-run');

        $this->info('Fetching leads...');

        // Chunk to handle memory
        $query = Lead::query()->with('sessions');
        // Optimize: verify loop

        $bar = $this->output->createProgressBar($query->count());
        $updated = 0;

        $query->chunk(100, function ($leads) use ($calculator, $dryRun, &$updated, $bar) {
            foreach ($leads as $lead) {
                // Aggregate stats
                $clicks = $lead->sessions->sum('clicks');
                $duration = $lead->sessions->sum('duration_seconds');

                // Calculate Prio
                $newPrio = $calculator->calculatePriority($clicks, $duration);

                if ($lead->priority->value !== $newPrio->value) {
                    if ($dryRun) {
                        $this->info("  Lead {$lead->id}: {$lead->priority->value} -> {$newPrio->value} (C:$clicks, D:$duration)");
                    } else {
                        $lead->priority = $newPrio;
                        // Avoid timestamp touch? No, usually valid to touch.
                        $lead->saveQuietly(); // Don't trigger observers?
                    }
                    $updated++;
                }
                $bar->advance();
            }
        });

        $bar->finish();
        $this->newLine();
        $this->info("Recalculated. Updated: $updated");
    }
}
