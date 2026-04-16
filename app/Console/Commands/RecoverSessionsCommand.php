<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Src\Domain\Leads\Entities\Lead;

class RecoverSessionsCommand extends Command
{
    protected $signature = 'leads:recover-sessions {file}';

    protected $description = 'Recover missing sessions from legacy SQL dump';

    public function handle()
    {
        $path = $this->argument('file');
        if (! file_exists($path)) {
            $this->error("File not found: $path");

            return 1;
        }

        $this->info('Scanning file line by line...');
        $handle = fopen($path, 'r');
        if (! $handle) {
            $this->error('Cannot open file.');

            return 1;
        }

        $buffer = '';
        $inInsert = false;
        $currentTable = '';

        $targetTables = ['leads', 'calc_leads', 'pm_leads', 'items', 'activities_audit'];
        $totalRecovered = 0;
        $totalVisits = 0;
        $tablesFound = [];

        while (($line = fgets($handle)) !== false) {
            $trimmed = trim($line);
            if (empty($trimmed) || str_starts_with($trimmed, '--') || str_starts_with($trimmed, '/*')) {
                continue;
            }

            if (! $inInsert) {
                if (preg_match('/INSERT INTO `?(\w+)`?.*?VALUES/i', $line, $m)) {
                    $tableName = strtolower($m[1]);
                    if (! isset($tablesFound[$tableName])) {
                        $this->info("Found table: $tableName");
                        $tablesFound[$tableName] = true;
                    }

                    if (in_array($tableName, $targetTables)) {
                        $inInsert = true;
                        $currentTable = $tableName;
                        $buffer = $line;
                        $this->info("  -> Processing INSERT block for $tableName...");
                    }
                }
            } else {
                $buffer .= $line;
                if (str_ends_with(trim($line), ';')) {
                    $this->processInsertBlock($currentTable, $buffer, $totalRecovered, $totalVisits);
                    $inInsert = false;
                    $buffer = '';
                    $currentTable = '';
                }
            }
        }
        fclose($handle);

        $this->info("Recovery Complete. Leads Recovered: $totalRecovered. Visits: $totalVisits");
    }

    private function processInsertBlock($tableName, $sql, &$totalRecovered, &$totalVisits)
    {
        if (preg_match('/VALUES\s*(.*);/si', $sql, $m)) {
            $valuesBlock = $m[1];
            $rows = $this->extractRows($valuesBlock);
            $this->info('    -> Extracted '.count($rows)." rows from $tableName block.");

            foreach ($rows as $row) {
                if (! isset($row[0])) {
                    continue;
                }
                $legacyId = (int) $row[0];

                $lead = Lead::find($legacyId);
                if (! $lead) {
                    continue;
                }

                // Skip if lead already has valid sessions
                if ($lead->sessions()->where('clicks', '>', 0)->exists()) {
                    continue;
                }

                $visits = [];
                $jsonRaw = null;

                // Check standard column 47
                if (isset($row[47])) {
                    $jsonRaw = $this->cleanString($row[47]);
                    $visits = json_decode($jsonRaw, true);
                }

                // Fallback to raw_data column 51 if standard failed
                if (empty($visits) || ! is_array($visits)) {
                    if (isset($row[51])) {
                        $rd = json_decode($this->cleanString($row[51]), true);
                        if (isset($rd['sessions'][0]['visits'])) {
                            $visits = [];
                            foreach ($rd['sessions'] as $s) {
                                if (isset($s['visits'])) {
                                    $visits = array_merge($visits, $s['visits']);
                                }
                            }
                            // Use raw_data JSON if primary was empty
                            if (! empty($visits)) {
                                $jsonRaw = $this->cleanString($row[51]);
                            }
                        }
                    }
                }

                if (empty($visits) || ! is_array($visits)) {
                    continue;
                }

                $sessionId = $legacyId;
                try {
                    DB::table('lead_sessions')->updateOrInsert(
                        ['id' => $sessionId],
                        [
                            'lead_id' => $lead->id,
                            'clicks' => count($visits),
                            'duration_seconds' => array_sum(array_column($visits, 'duration_secs')),
                            'raw_data' => $jsonRaw,
                            'created_at' => $lead->created_at,
                            'updated_at' => $lead->updated_at,
                        ]
                    );

                    DB::table('lead_visits')->where('session_id', $sessionId)->delete();

                    $visitsData = [];
                    foreach ($visits as $v) {
                        $visitsData[] = [
                            'session_id' => $sessionId,
                            'url' => $v['url'] ?? '',
                            'started_at' => isset($v['startedAt']) ? date('Y-m-d H:i:s', strtotime($v['startedAt'])) : null,
                            'duration_seconds' => $v['duration_secs'] ?? 0,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ];
                    }

                    if (! empty($visitsData)) {
                        DB::table('lead_visits')->insert($visitsData);
                        $totalVisits += count($visitsData);
                    }
                    $totalRecovered++;

                } catch (\Exception $e) {
                    // ignore
                }
            }
        }
    }

    private function extractRows($sqlValues)
    {
        $rows = [];
        $sqlValues = trim($sqlValues);
        if (str_starts_with($sqlValues, '(')) {
            $sqlValues = substr($sqlValues, 1);
        }
        if (str_ends_with($sqlValues, ')')) {
            $sqlValues = substr($sqlValues, 0, -1);
        }

        // Robust split: handles sql string literals better
        $chunks = preg_split('/\)\s*,\s*\(/', $sqlValues);

        foreach ($chunks as $chunk) {
            $rows[] = str_getcsv($chunk, ',', "'", '\\');
        }

        return $rows;
    }

    private function cleanString($value)
    {
        if ($value === null || strtoupper(trim($value)) === 'NULL') {
            return null;
        }
        $value = trim($value);
        $value = trim($value, "'\"");

        return stripslashes($value);
    }
}
