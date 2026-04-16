<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class RecoverExtrasCommand extends Command
{
    protected $signature = 'leads:recover-extras {file}';

    protected $description = 'Recover status, notes, reminders, and interactions from legacy SQL dump using ID/Email mapping';

    private $legacyToNewIdMap = [];

    private $mapBuilt = false;

    public function handle()
    {
        ini_set('memory_limit', '1G');
        $path = $this->argument('file');

        if (! file_exists($path)) {
            $this->error("File not found: $path");

            return;
        }

        // Step 1: Build Map
        $this->info('Step 1: Building Legacy -> New ID Map (Raw SQL)...');
        $mappedCount = $this->buildIdMap($path);
        $this->info("Map Built. Total Mapped: $mappedCount");

        if ($mappedCount === 0) {
            $this->warn('No leads mapped. Exiting.');

            return;
        }

        // Step 2: Process Data
        $this->info('Step 2: Processing Data using Map...');
        $this->processData($path);
    }

    private function buildIdMap($path)
    {
        $existingMap = [];
        try {
            // Get ID, Email, Company, Name for extended matching
            $rows = DB::connection('mysql')->select('SELECT id, contact_email, contact_name, company_id FROM leads');

            // Pre-load company names
            $companies = [];
            $compRows = DB::connection('mysql')->select('SELECT id, name FROM lead_companies');
            foreach ($compRows as $c) {
                $companies[$c->id] = strtolower(trim($c->name));
            }

            foreach ($rows as $r) {
                $id = (int) $r->id;
                $existingMap['ID:'.$id] = $id;
                if (! empty($r->contact_email)) {
                    $existingMap['EMAIL:'.strtolower(trim($r->contact_email))] = $id;
                }
                if (! empty($r->contact_name) && ! in_array(strtolower($r->contact_name), ['unknown', 'unbekannt'])) {
                    $existingMap['NAME:'.strtolower(trim($r->contact_name))] = $id;
                }
                if (! empty($r->company_id) && isset($companies[$r->company_id])) {
                    $existingMap['COMP:'.$companies[$r->company_id]] = $id;
                }
            }
        } catch (\Exception $e) {
            $this->error('Map Build Failed: '.$e->getMessage());

            return 0;
        }

        $mappedCount = 0;
        $handle = fopen($path, 'r');
        if (! $handle) {
            return 0;
        }

        $buffer = '';
        $inInsert = false;
        $currentTable = '';

        while (($line = fgets($handle)) !== false) {
            if (empty(trim($line))) {
                continue;
            }

            if (! $inInsert) {
                if (preg_match('/INSERT INTO `?(\w+)`?/i', $line, $m)) {
                    $tableName = strtolower($m[1]);
                    if ($tableName === 'leads' || $tableName === 'pm_leads') {
                        $inInsert = true;
                        $currentTable = $tableName;
                        $buffer = $line;
                    }
                }
            } else {
                $buffer .= $line;
                if (str_ends_with(trim($line), ';')) {
                    if (preg_match('/VALUES\s*(.*);/si', $buffer, $m)) {
                        $rows = $this->extractRows($m[1]);
                        foreach ($rows as $row) {
                            if (! isset($row[0])) {
                                continue;
                            }
                            $legacyId = (int) $row[0];

                            $newId = null;

                            if (isset($existingMap['ID:'.$legacyId])) {
                                $newId = $existingMap['ID:'.$legacyId];
                            } elseif (isset($row[6]) && ($email = strtolower($this->cleanString($row[6]))) && isset($existingMap['EMAIL:'.$email])) {
                                $newId = $existingMap['EMAIL:'.$email];
                            } elseif (isset($row[3]) && ($comp = strtolower($this->cleanString($row[3]))) && isset($existingMap['COMP:'.$comp])) {
                                $newId = $existingMap['COMP:'.$comp];
                            } elseif (isset($row[5]) && ($name = strtolower($this->cleanString($row[5]))) && isset($existingMap['NAME:'.$name])) {
                                $newId = $existingMap['NAME:'.$name];
                            }

                            if ($newId) {
                                $this->legacyToNewIdMap[$legacyId] = $newId;
                                $mappedCount++;
                            }
                        }
                    }
                    $inInsert = false;
                    $buffer = '';
                }
            }
        }
        fclose($handle);

        return $mappedCount;
    }

    private function processData($path)
    {
        $handle = fopen($path, 'r');
        $stats = ['leads_updated' => 0, 'notes_created' => 0, 'interactions_created' => 0, 'errors' => 0];

        $buffer = '';
        $inInsert = false;
        $currentTable = '';

        while (($line = fgets($handle)) !== false) {
            if (empty(trim($line))) {
                continue;
            }

            if (! $inInsert) {
                if (preg_match('/INSERT INTO `?(\w+)`?/i', $line, $m)) {
                    $tableName = strtolower($m[1]);
                    if (in_array($tableName, ['leads', 'pm_leads', 'lead_notes', 'lead_interactions', 'reminders'])) {
                        $inInsert = true;
                        $currentTable = $tableName;
                        $buffer = $line;
                    }
                }
            } else {
                $buffer .= $line;
                if (str_ends_with(trim($line), ';')) {
                    $this->processBlock($currentTable, $buffer, $stats);
                    $inInsert = false;
                    $buffer = '';
                }
            }
        }
        fclose($handle);

        foreach ($stats as $k => $v) {
            $this->info("  $k: $v");
        }
    }

    private function processBlock($tableName, $sql, &$stats)
    {
        if (preg_match('/VALUES\s*(.*);/si', $sql, $m)) {
            $rows = $this->extractRows($m[1]);
            foreach ($rows as $row) {
                if (! isset($row[0])) {
                    continue;
                }

                if ($tableName === 'leads' || $tableName === 'pm_leads') {
                    $this->processLeadStatus($row, $stats);
                } elseif ($tableName === 'lead_notes') {
                    $this->processLeadNote($row, $stats);
                } elseif ($tableName === 'lead_interactions') {
                    $this->processLeadInteraction($row, $stats);
                } elseif ($tableName === 'reminders') {
                    $this->processReminder($row, $stats);
                }
            }
        }
    }

    private function processLeadStatus($row, &$stats)
    {
        $legacyId = (int) $row[0];
        if (! isset($this->legacyToNewIdMap[$legacyId])) {
            return;
        }
        $newId = $this->legacyToNewIdMap[$legacyId];

        if (! isset($row[11])) {
            return;
        }
        $val = strtolower($this->cleanString($row[11]));

        $newStatus = null;
        if ($val === 'neu') {
            $newStatus = 'new';
        } elseif ($val === 'in_bearbeitung') {
            $newStatus = 'in_progress';
        } elseif ($val === 'konvertiert') {
            $newStatus = 'converted';
        } elseif ($val === 'kein_interesse') {
            $newStatus = 'no_interest';
        } elseif ($val === 'interesse') {
            $newStatus = 'interested';
        }

        if ($newStatus) {
            try {
                $affected = DB::connection('mysql')->update('
                    UPDATE leads 
                    SET status = ?, is_converted = ? 
                    WHERE id = ? 
                ', [
                    $newStatus,
                    ($newStatus === 'converted' ? 1 : 0),
                    $newId,
                ]);
                if ($affected) {
                    $stats['leads_updated']++;
                }
            } catch (\Exception $e) {
                $stats['errors']++;
            }
        }
    }

    private function processLeadNote($row, &$stats)
    {
        if (! isset($row[1]) || ! isset($row[3])) {
            return;
        }
        $legacyLeadId = (int) $row[1];
        if (! isset($this->legacyToNewIdMap[$legacyLeadId])) {
            return;
        }
        $newId = $this->legacyToNewIdMap[$legacyLeadId];

        $content = $this->cleanString($row[3]);
        if (empty($content)) {
            return;
        }

        $exists = DB::connection('mysql')->select('SELECT 1 FROM lead_notes WHERE lead_id = ? AND note = ? LIMIT 1', [$newId, $content]);
        if (! empty($exists)) {
            return;
        }

        try {
            DB::connection('mysql')->insert('
                INSERT INTO lead_notes (lead_id, user_id, note, created_at, updated_at)
                VALUES (?, ?, ?, ?, ?)
            ', [
                $newId,
                isset($row[2]) ? (int) $row[2] : 1,
                $content,
                isset($row[4]) ? $this->cleanString($row[4]) : now(),
                isset($row[5]) ? $this->cleanString($row[5]) : now(),
            ]);
            $stats['notes_created']++;
        } catch (\Exception $e) {
            $stats['errors']++;
        }
    }

    private function processLeadInteraction($row, &$stats)
    {
        if (! isset($row[1])) {
            return;
        }
        $legacyLeadId = (int) $row[1];
        if (! isset($this->legacyToNewIdMap[$legacyLeadId])) {
            return;
        }
        $newId = $this->legacyToNewIdMap[$legacyLeadId];

        $called = isset($row[2]) && (int) $this->cleanString($row[2]) == 1 ? 1 : 0;
        $emailed = isset($row[3]) && (int) $this->cleanString($row[3]) == 1 ? 1 : 0;

        if (! $called && ! $emailed) {
            return;
        }

        $createdAt = isset($row[4]) ? $this->cleanString($row[4]) : now();

        // Check if record exists
        $existing = DB::connection('mysql')->selectOne('SELECT * FROM lead_interactions WHERE lead_id = ?', [$newId]);

        try {
            if ($existing) {
                // Update existing record
                DB::connection('mysql')->update('
                    UPDATE lead_interactions 
                    SET called = ?, 
                        emailed = ?, 
                        last_called_at = CASE WHEN ? = 1 THEN ? ELSE last_called_at END,
                        last_emailed_at = CASE WHEN ? = 1 THEN ? ELSE last_emailed_at END,
                        updated_at = ?
                    WHERE lead_id = ?
                ', [
                    $existing->called || $called,
                    $existing->emailed || $emailed,
                    $called,
                    $createdAt,
                    $emailed,
                    $createdAt,
                    now(),
                    $newId,
                ]);
            } else {
                // Insert new record
                DB::connection('mysql')->insert('
                    INSERT INTO lead_interactions 
                    (lead_id, called, emailed, last_called_at, last_emailed_at, created_at, updated_at)
                    VALUES (?, ?, ?, ?, ?, ?, ?)
                ', [
                    $newId,
                    $called,
                    $emailed,
                    $called ? $createdAt : null,
                    $emailed ? $createdAt : null,
                    $createdAt,
                    now(),
                ]);
            }
            $stats['interactions_created']++;
        } catch (\Exception $e) {
            $stats['errors']++;
        }
    }

    private function processReminder($row, &$stats)
    {
        if (! isset($row[1])) {
            return;
        }
        $legacyLeadId = (int) $row[1];
        if (! isset($this->legacyToNewIdMap[$legacyLeadId])) {
            return;
        }
        $newId = $this->legacyToNewIdMap[$legacyLeadId];

        $parts = [];
        $dueDate = null;
        foreach ($row as $k => $v) {
            if ($k <= 1) {
                continue;
            }
            $val = $this->cleanString($v);
            if (empty($val)) {
                continue;
            }
            if (preg_match('/^\d{4}-\d{2}-\d{2}/', $val)) {
                $dueDate = $val;

                continue;
            }
            if (is_numeric($val) && strlen($val) < 5) {
                continue;
            }
            $parts[] = $val;
        }

        if (empty($parts) && ! $dueDate) {
            return;
        }
        $noteContent = 'Reminder: '.implode(' - ', $parts);
        if ($dueDate) {
            $noteContent .= " (Due: $dueDate)";
        }

        $exists = DB::connection('mysql')->select('SELECT 1 FROM lead_notes WHERE lead_id = ? AND note = ? LIMIT 1', [$newId, $noteContent]);
        if (! empty($exists)) {
            return;
        }

        try {
            DB::connection('mysql')->insert('
                INSERT INTO lead_notes (lead_id, user_id, note, created_at, updated_at)
                VALUES (?, ?, ?, ?, ?)
            ', [
                $newId,
                1,
                $noteContent,
                now(),
                now(),
            ]);
            $stats['notes_created']++;
        } catch (\Exception $e) {
            $stats['errors']++;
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
        $value = trim($value);

        return stripslashes($value);
    }
}
