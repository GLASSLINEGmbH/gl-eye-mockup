<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Src\Domain\Leads\Entities\Lead;
use Src\Domain\Leads\Services\LeadPriorityCalculator;

class RecalculateLeadPriorityCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'leads:recalculate-priority {--workspace= : Limit to specific workspace}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Recalculate priority for all leads based on new logic';

    /**
     * Execute the console command.
     */
    public function handle(LeadPriorityCalculator $calculator)
    {
        $this->info('Starting priority recalculation...');

        $query = Lead::query();

        if ($this->option('workspace')) {
            $query->where('workspace_id', $this->option('workspace'));
        }

        // Eager load sums for calculation
        $query->withSum('sessions', 'clicks')->withSum('sessions', 'duration_seconds');

        $bar = $this->output->createProgressBar($query->count());
        $bar->start();

        $query->chunk(100, function ($leads) use ($calculator, $bar) {
            foreach ($leads as $lead) {
                // Get visits and duration from aggregated relationship sums
                $vis = (int) $lead->sessions_sum_clicks;
                $dur = (int) $lead->sessions_sum_duration_seconds;

                // Also check if we have direct columns (some projects promote these)
                // But typically they are in 'details' JSON or aggregating relations

                // Let's rely on the calculator.
                $newPriority = $calculator->calculatePriority($vis, $dur);
                $newScore = $calculator->calculateScore($vis, $dur);

                if ($lead->priority !== $newPriority || $lead->score !== $newScore) {
                    $lead->update([
                        'priority' => $newPriority,
                        'score' => $newScore,
                    ]);
                }

                $bar->advance();
            }
        });

        $bar->finish();
        $this->newLine();
        $this->info('Priority recalculation completed.');
    }
}
