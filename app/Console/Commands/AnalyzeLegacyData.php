<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class AnalyzeLegacyData extends Command
{
    protected $signature = 'import:analyze-legacy {--file=smibriadmin22_pm_glassline.sql}';

    protected $description = 'Analyze legacy SQL file structure';

    public function handle()
    {
        $file = base_path($this->option('file'));

        if (! File::exists($file)) {
            $this->error("File not found: {$file}");

            return 1;
        }

        $this->info('Analyzing legacy SQL file...');
        $this->newLine();

        $content = File::get($file);
        $lines = explode("\n", $content);

        // Find all table names
        $tables = [];
        $currentTable = null;
        $tableColumns = [];

        foreach ($lines as $lineNum => $line) {
            // CREATE TABLE detection
            if (preg_match('/CREATE TABLE\s+`?([a-z_]+)`?/i', $line, $matches)) {
                $currentTable = $matches[1];
                $tables[$currentTable] = [];
                $tableColumns[$currentTable] = [];
            }

            // Column detection
            if ($currentTable && preg_match('/^\s+`([a-z_]+)`\s+([a-z]+)/i', $line, $matches)) {
                $tableColumns[$currentTable][] = $matches[1];
            }

            // INSERT INTO detection with count
            if (preg_match('/INSERT INTO `?([a-z_]+)`?\s/i', $line, $matches)) {
                $tableName = $matches[1];
                if (! isset($tables[$tableName])) {
                    $tables[$tableName] = 0;
                }
                // Count values
                $valueMatches = substr_count($line, '),(');
                $tables[$tableName] += $valueMatches + 1;
            }
        }

        // Display results
        $this->info('📊 TABLES FOUND:');
        $this->newLine();

        $priorityTables = ['backend_users', 'users', 'leads', 'activities', 'backend_user_groups', 'user_roles'];

        foreach ($tables as $table => $count) {
            $priority = in_array($table, $priorityTables) ? '⭐' : '  ';
            $this->line("{$priority} {$table}: ~{$count} rows");

            if (isset($tableColumns[$table]) && count($tableColumns[$table]) > 0) {
                $this->line('    Columns: '.implode(', ', array_slice($tableColumns[$table], 0, 8)));
            }
        }

        $this->newLine();
        $this->info('✅ Analysis complete!');

        return 0;
    }
}
