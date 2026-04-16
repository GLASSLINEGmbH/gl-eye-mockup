<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class ExtractLegacySamples extends Command
{
    protected $signature = 'import:extract-samples {--file=smibriadmin22_pm_glassline.sql}';

    protected $description = 'Extract sample data from legacy SQL to understand structure';

    public function handle()
    {
        $file = base_path($this->option('file'));

        if (! File::exists($file)) {
            $this->error("File not found: {$file}");

            return 1;
        }

        $this->info('Extracting sample data...');
        $this->newLine();

        $samples = [
            'users' => [],
            'leads' => [],
            'lead_activities' => [],
            'role_user' => [],
        ];

        $handle = fopen($file, 'r');
        $currentInsert = '';

        while (($line = fgets($handle)) !== false && (array_sum(array_map('count', $samples)) < 20)) {
            $line = trim($line);

            // Skip comments
            if (empty($line) || substr($line, 0, 2) === '--' || substr($line, 0, 2) === '/*') {
                continue;
            }

            // Collect multi-line INSERT
            if (stripos($line, 'INSERT INTO') === 0) {
                $currentInsert = $line;
            } elseif (! empty($currentInsert)) {
                $currentInsert .= ' '.$line;
            }

            // Process complete INSERT
            if (! empty($currentInsert) && substr(rtrim($currentInsert), -1) === ';') {
                $this->extractSample($currentInsert, $samples);
                $currentInsert = '';
            }
        }

        fclose($handle);

        // Display samples
        foreach ($samples as $table => $tablesamples) {
            if (count($tablesamples) > 0) {
                $this->info("📋 {$table} samples:");
                foreach ($tablesamples as $idx => $sample) {
                    $this->line('  Sample '.($idx + 1).':');
                    $this->line('    '.substr($sample, 0, 200));
                    if (strlen($sample) > 200) {
                        $this->line('    ... (truncated)');
                    }
                }
                $this->newLine();
            }
        }

        return 0;
    }

    private function extractSample(string $sql, array &$samples)
    {
        // Extract table name
        if (! preg_match('/INSERT INTO [`\']?(\w+)[`\']?\s/i', $sql, $matches)) {
            return;
        }

        $tableName = $matches[1];

        if (! isset($samples[$tableName])) {
            return;
        }

        if (count($samples[$tableName]) >= 5) {
            return; // Already have enough samples
        }

        // Extract first value set
        if (preg_match('/VALUES\s*\(([^)]+(?:\([^)]*\))?[^)]*)\)/is', $sql, $valueMatches)) {
            $samples[$tableName][] = $valueMatches[1];
        }
    }
}
