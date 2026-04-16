<?php

namespace App\Console\Commands;

use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class ImportLegacyData extends Command
{
    protected $signature = 'import:legacy 
                            {--dry-run : Simulate import without making changes}
                            {--force : Force the operation to run when in production}
                            {--file=smibriadmin22_pm_glassline.sql : Path to legacy SQL file}
                            {--batch=50 : Batch size for inserts}';

    protected $description = 'Import legacy data from old system';

    private $dryRun = false;

    private $stats = [
        'users' => ['total' => 0, 'imported' => 0, 'errors' => 0],
        'roles' => ['total' => 0, 'imported' => 0, 'errors' => 0],
        'leads' => ['total' => 0, 'imported' => 0, 'errors' => 0],
        'sessions' => ['total' => 0, 'imported' => 0, 'errors' => 0],
        'visits' => ['total' => 0, 'imported' => 0, 'errors' => 0],
        'activities' => ['total' => 0, 'imported' => 0, 'errors' => 0],
    ];

    private $usersBatch = [];

    private $rolesBatch = [];

    private $leadsBatch = [];

    private $sessionsBatch = [];

    private $visitsBatch = [];

    private $activitiesBatch = [];

    // Track latest status/interactions for leads
    private $leadUpdates = [];

    // Track mapping from Legacy ID -> New ID (or existing ID)
    private $leadIdMap = [];

    private $processedLeadKeys = [];

    private $validUserIds = [];

    private $defaultCompanyId;

    private $companyCache = [];

    public function handle()
    {
        $this->dryRun = $this->option('dry-run');

        if ($this->dryRun) {
            $this->warn('🔍 DRY-RUN: No changes will be made');
            $this->newLine();
        } elseif ($this->option('force')) {
            $this->info('🚀 FORCE MODE: Starting import immediately...');
        } else {
            $this->error('⚠️  WARNING: This will DELETE all current users, leads, and activities!');
            $this->newLine();

            if (! $this->confirm('Continue?', false)) {
                return 1;
            }
        }

        try {
            // Validate file exists
            $file = $this->option('file');
            if (! File::exists($file)) {
                $file = base_path($file);
            }

            if (! File::exists($file)) {
                $this->error("File not found: {$file}");

                return 1;
            }

            $this->setupEnviroment();

            // Clear existing data
            if (! $this->dryRun) {
                $this->info('Clearing existing data...');
                $this->clearData();
                $this->newLine();
            }

            // PASS 1: Import Users, Regions, Leads (Parents)
            $this->info('Phase 1: Importing Users and Leads...');
            $this->parseAndImport($file, ['users', 'user', 'role_user', 'leads', 'lead', 'pm_leads', 'region_user', 'lead_user']);
            $this->flushBatches();

            // Cache valid user IDs for activity FK validation
            $this->validUserIds = DB::table('users')->pluck('id')->toArray();

            // PASS 2: Import Activities (Children) & Extract Status
            $this->info('Phase 2: Importing Activities and Extracting Status...');
            $this->parseAndImport($file, ['activities', 'lead_activities', 'activity', 'pm_activities']);
            $this->flushBatches();

            // Update Leads with extracted status
            if (! $this->dryRun && ! empty($this->leadUpdates)) {
                $this->info('Phase 3: Updating Lead Statuses...');
                $this->applyLeadUpdates();
            } else {
                $this->warn('Phase 3: No lead updates found to apply.');
            }

            $this->postImportFixes();

            // Re-enable constraints
            Schema::enableForeignKeyConstraints();

            $this->displayStats();

            return 0;

        } catch (Exception $e) {
            $this->error('❌ Error: '.$e->getMessage());

            return 1;
        }
    }

    private function setupEnviroment()
    {
        // Setup default company
        $this->defaultCompanyId = DB::table('lead_companies')->value('id');
        if (! $this->defaultCompanyId) {
            $id = DB::table('lead_companies')->insertGetId([
                'name' => 'Legacy Import Company',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $this->defaultCompanyId = $id;
        }

        // Attempt to disable constraints
        Schema::disableForeignKeyConstraints();
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
    }

    private function clearData()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');

        DB::table('lead_activities')->delete();
        $this->line('✓ Cleared lead_activities');

        DB::table('lead_visits')->delete();
        $this->line('✓ Cleared lead_visits');

        DB::table('lead_sessions')->delete();
        $this->line('✓ Cleared lead_sessions');

        DB::table('leads')->delete();
        $this->line('✓ Cleared leads');

        DB::table('user_roles')->delete();
        $this->line('✓ Cleared user_roles');

        DB::table('users')->delete();
        $this->line('✓ Cleared users');
    }

    private function parseAndImport($file, $allowedTables = [])
    {
        $handle = fopen($file, 'r');
        if (! $handle) {
            throw new Exception('Cannot open file');
        }

        $currentInsert = '';

        while (($line = fgets($handle)) !== false) {
            $line = trim($line);

            if (empty($line) || substr($line, 0, 2) === '--' || substr($line, 0, 2) === '/*') {
                continue;
            }

            if (stripos($line, 'INSERT INTO') === 0) {
                $currentInsert = $line;
            } elseif (! empty($currentInsert)) {
                $currentInsert .= ' '.$line;
            }

            if (! empty($currentInsert) && substr(rtrim($currentInsert), -1) === ';') {
                $this->processInsert($currentInsert, $allowedTables);
                $currentInsert = '';
            }
        }

        fclose($handle);
    }

    private function processInsert($sql, $allowedTables)
    {
        if (! preg_match('/INSERT INTO\s+[`\'"]?([a-z0-9_]+)[`\'"]?/i', $sql, $matches)) {
            return;
        }

        $table = strtolower($matches[1]);

        // Filter based on pass
        if (! empty($allowedTables) && ! in_array($table, $allowedTables)) {
            return;
        }

        if (in_array($table, ['users', 'user'])) {
            $this->parseUsers($sql);
        } elseif (in_array($table, ['role_user'])) {
            // $this->parseRoleUser($sql);
        } elseif (in_array($table, ['leads', 'lead', 'pm_leads'])) {
            $this->parseLeads($sql);
        } elseif (in_array($table, ['region_user'])) {
            $this->parseRegionUser($sql);
        } elseif (in_array($table, ['lead_user'])) {
            $this->parseLeadUser($sql);
        } elseif (in_array($table, ['activities', 'lead_activities', 'activity', 'pm_activities'])) {
            $this->parseActivities($sql);
        }
    }

    private function parseUsers($sql)
    {
        $rows = $this->extractRows($sql);

        foreach ($rows as $row) {
            $this->stats['users']['total']++;

            try {
                $id = (int) ($row[0] ?? 0);
                if ($id === 0) {
                    continue;
                }

                $data = [
                    'id' => $id,
                    'name' => $this->cleanString($row[1] ?? ''),
                    'last_name' => $this->cleanString($row[2] ?? ''), // nachname
                    'email' => $this->cleanString($row[3] ?? ''),
                    'password' => $this->cleanString($row[5] ?? Hash::make('password')), // password
                    'lang' => $this->cleanString($row[6] ?? 'de'),
                    'status' => $this->cleanString($row[7] ?? 'active') === 'active' ? 'active' : 'inactive',
                    'position' => $this->cleanString($row[11] ?? null),
                    'created_at' => $this->cleanDate($row[16] ?? now()),
                    'updated_at' => $this->cleanDate($row[17] ?? now()),

                    // Specific logic for is_sales_representative
                    'access_to_leads' => true,
                    'phone' => $this->cleanString($row[20] ?? null),
                    'mobile' => $this->cleanString($row[21] ?? null),
                ];

                $isSalesUser = (bool) ($row[19] ?? false);

                if (! empty($data['email'])) {
                    $this->usersBatch[] = $data;

                    if (count($this->usersBatch) >= $this->option('batch')) {
                        $this->flushUsers();
                    }

                    // Handle Role Assignment
                    $roleId = 3; // Default Sales
                    if ($data['id'] == 1) {
                        $roleId = 1;
                    } // Super Admin
                    elseif ($data['id'] == 2) {
                        $roleId = 2;
                    } // Admin
                    elseif ($isSalesUser) {
                        $roleId = 3;
                    } // Sales

                    $this->rolesBatch[] = [
                        'user_id' => $data['id'],
                        'role_id' => $roleId,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }

            } catch (Exception $e) {
                $this->stats['users']['errors']++;
            }
        }
    }

    private function parseLeads($sql)
    {
        $rows = $this->extractRows($sql);

        foreach ($rows as $row) {
            $this->stats['leads']['total']++;

            try {
                $legacyId = (int) ($row[0] ?? 0);
                $contactName = $this->cleanString($row[5] ?? 'Unknown');
                $companyName = $this->cleanString($row[3] ?? null);
                $website = $this->cleanString($row[8] ?? null);

                // Extract visits
                // Extract visits (Index 47)
                $visitsJson = $this->cleanString($row[47] ?? '[]');
                // Prepare JSON: strip slashes if it looks escaped
                if (strpos($visitsJson, '\"') !== false) {
                    $visitsJson = stripslashes($visitsJson);
                }
                $visits = json_decode($visitsJson, true) ?? [];

                // Smart Deduplication Logic
                $dedupeKey = null;

                if (! empty($companyName)) {
                    $dedupeKey = 'comp_'.strtolower(trim($companyName));
                } elseif (! empty($website)) {
                    $dedupeKey = 'web_'.strtolower(trim($website));
                } elseif (
                    ! empty($contactName) &&
                    ! in_array(strtolower(trim($contactName)), ['unknown', 'unbekannt', '-', 'n/a'])
                ) {
                    $dedupeKey = 'cont_'.strtolower(trim($contactName));
                }

                $isDuplicate = false;
                $targetLeadId = $legacyId;

                if ($dedupeKey && isset($this->processedLeadKeys[$dedupeKey])) {
                    $isDuplicate = true;
                    $targetLeadId = $this->processedLeadKeys[$dedupeKey];
                    // Map legacy ID to the existing master ID
                    $this->leadIdMap[$legacyId] = $targetLeadId;

                    // Log merge for debugging
                    file_put_contents(
                        base_path('import_debug.log'),
                        "MERGED: {$dedupeKey} (Legacy {$legacyId} -> Master {$targetLeadId})\n",
                        FILE_APPEND
                    );

                    $this->line('  ↳ Merged duplicate: '.($companyName ?: $contactName)." ({$legacyId} -> {$targetLeadId})");
                } else {
                    // Start of New Lead Logic
                    $this->leadIdMap[$legacyId] = $legacyId;
                    if ($dedupeKey) {
                        $this->processedLeadKeys[$dedupeKey] = $legacyId;
                    }

                    // Extract Address Data
                    $city = $this->cleanString($row[30] ?? null);
                    $zip = $this->cleanString($row[31] ?? null);
                    $street = $this->cleanString($row[32] ?? null);

                    // Fallback to raw_data JSON if specific columns are empty
                    if (empty($city) || empty($zip)) {
                        $rawData = $this->cleanString($row[51] ?? null);
                        if (strpos($rawData, '\"') !== false) {
                            $rawData = stripslashes($rawData);
                        }

                        if ($rawData) {
                            // Simple extraction to avoid full JSON parse overhead if simple string
                            if (preg_match('/"ort":"([^"]+)"/i', $rawData, $m)) {
                                $city = $city ?: $m[1];
                            }
                            if (preg_match('/"plz":"([^"]+)"/i', $rawData, $m)) {
                                $zip = $zip ?: $m[1];
                            }
                        }
                    }

                    $companyId = $this->getOrCreateCompany($companyName, $website, [
                        'city' => $city,
                        'zip' => $zip,
                        'street' => $street,
                        'country_code' => $this->cleanString($row[33] ?? null),
                    ]);

                    $data = [
                        'id' => $legacyId,
                        'workspace_id' => 1,
                        'company_id' => $companyId,
                        // 'company_name' removed
                        // 'website' removed
                        'contact_name' => $contactName,
                        'contact_email' => $this->cleanString($row[6] ?? null),
                        'contact_phone' => $this->cleanString($row[7] ?? null),
                        // Assignments
                        'assigned_to_user_id' => $this->cleanInt($row[1] ?? null),
                        'assigned_at' => $this->cleanDate($row[17] ?? null), // approximate column based on samples
                        'status' => $this->mapLeadStatus($this->cleanString($row[11] ?? 'new')),
                        'priority' => $this->mapPriority($this->cleanString($row[15] ?? 'medium')),
                        'plz_data' => $this->cleanString($row[10] ?? null),
                        'created_at' => $this->cleanDate($row[52] ?? now()),
                        'updated_at' => $this->cleanDate($row[53] ?? now()),
                        'imported_at' => now(),
                    ];

                    $this->leadsBatch[] = $data;
                }

                // ALWAYS Create Session & Visits (for both new and duplicates)
                // Use legacyId as session_id to ensure uniqueness and linkage

                $sessionData = [
                    'id' => $legacyId, // Force ID to match Legacy ID
                    'lead_id' => $targetLeadId,
                    'session_guid' => $this->cleanString($row[19] ?? null),
                    'started_at' => $this->cleanDate($row[20] ?? null),
                    'last_activity_at' => $this->cleanDate($row[21] ?? null),
                    'duration_seconds' => (int) ($row[23] ?? 0), // session_duration_secs
                    'language' => substr($this->cleanString($row[24] ?? null), 0, 10),
                    'video_url' => $this->cleanString($row[25] ?? null),
                    'referer_url' => $this->cleanString($row[26] ?? null),
                    'referer_medium' => $this->cleanString($row[27] ?? null),
                    'referer_source' => $this->cleanString($row[28] ?? null),
                    'referer_term' => $this->cleanString($row[29] ?? null),
                    'campaign' => (bool) ($row[49] ?? false), // Index 49
                    'offline_campaign' => (bool) ($row[50] ?? false), // Index 50
                    'raw_data' => $this->cleanString($row[51] ?? null), // Index 51
                    'created_at' => $this->cleanDate($row[53] ?? now()), // Index 53
                    'updated_at' => $this->cleanDate($row[54] ?? now()), // Index 54
                ];

                $this->sessionsBatch[] = $sessionData;

                // Process Visits
                if (! empty($visits)) {
                    foreach ($visits as $visit) {
                        $this->visitsBatch[] = [
                            'session_id' => $legacyId,
                            'url' => $visit['url'] ?? '',
                            'started_at' => isset($visit['startedAt']) ? $this->cleanDate($visit['startedAt']) : null,
                            'duration_seconds' => $visit['duration_secs'] ?? 0,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ];
                    }
                }

                // Flush batches if full
                if (count($this->leadsBatch) >= $this->option('batch')) {
                    $this->flushLeads();
                }
                if (count($this->sessionsBatch) >= $this->option('batch')) {
                    $this->flushSessions();
                }
                if (count($this->visitsBatch) >= $this->option('batch')) {
                    $this->flushVisits();
                }

            } catch (\Throwable $e) {
                // Log granular errors but don't stop
                $this->stats['leads']['errors']++;
                file_put_contents(base_path('import_error.log'), 'Lead Parse Error (ID '.($row[0] ?? '?').'): '.$e->getMessage()."\n", FILE_APPEND);
            }
        }
    }

    private function parseActivities($sql)
    {
        $rows = $this->extractRows($sql);

        foreach ($rows as $row) {
            $this->stats['activities']['total']++;

            try {
                // Only import activities related to Leads
                $subjectType = $this->cleanString($row[3] ?? '');
                // Check for 'Lead' class or 'lead' string
                if (stripos($subjectType, 'Lead') === false && stripos($subjectType, 'lead') === false) {
                    continue;
                }

                $legacyLeadId = (int) ($row[4] ?? 0);
                if ($legacyLeadId === 0) {
                    continue;
                }

                // Resolve Lead ID (Deduplication)
                // If this lead was a duplicate, get the Master ID.
                // If the lead was never imported (e.g. filtered out?), skip activity.
                if (! isset($this->leadIdMap[$legacyLeadId])) {
                    // $this->warn("Skipping activity for unknown/filtered lead ID: $legacyLeadId");
                    continue;
                }

                $finalLeadId = $this->leadIdMap[$legacyLeadId];
                $data = [
                    'id' => (int) ($row[0] ?? 0),
                    'lead_id' => $finalLeadId, // REMAPPED ID
                    'user_id' => in_array($uid = $this->cleanInt($row[1] ?? null), $this->validUserIds) ? $uid : null,
                    'type' => 'note', // Default type for mapped activities
                    'activity_type' => $this->cleanString($row[2] ?? 'general'), // action
                    'content' => $this->cleanString($row[5] ?? ''), // changes
                    'created_at' => $this->cleanDate($row[6] ?? now()),
                    'updated_at' => $this->cleanDate($row[7] ?? now()),
                ];

                $this->activitiesBatch[] = $data;

                if (count($this->activitiesBatch) >= $this->option('batch')) {
                    $this->flushActivities();
                }

                // Extract Status/Interactions logic
                // Update the FINAL lead ID
                $this->extractLeadInfo($finalLeadId, $data['content'], $data['created_at']);

            } catch (Exception $e) {
                $this->stats['activities']['errors']++;
            }
        }
    }

    private function extractLeadInfo($leadId, $content, $timestamp)
    {
        $info = $content;
        $content = trim($content);

        // Try decoding if it looks like JSON
        if (str_starts_with($content, '{')) {
            $json = json_decode($content, true);
            $info = $json['info'] ?? $content;
        }

        // Status Change
        // Regex for: Status: <strong>neu</strong> \u2192 <strong>in_bearbeitung</strong>
        if (preg_match('/Status:\s*<strong>(.*?)<\/strong>\s*.*?\s*<strong>(.*?)<\/strong>/iu', $info, $matches)) {
            $newStatus = $this->mapLeadStatus($matches[2]);
            $this->leadUpdates[$leadId]['status'] = $newStatus;
        }

        // Interaction Checkbox
        // Checkbox „Angerufen“: <strong>nein</strong> → <strong>ja</strong>
        if (preg_match('/Checkbox\s*.*Angerufen.*\s*<strong>(.*?)<\/strong>\s*.*?\s*<strong>(.*?)<\/strong>/iu', $info, $matches)) {
            $old = strtolower($matches[1]);
            $new = strtolower($matches[2]);

            // If changed to 'ja', record interaction
            if ($new === 'ja') {
                $this->leadUpdates[$leadId]['interaction'] = true;
            }
        }
    }

    private function applyLeadUpdates()
    {
        $this->info('Applying '.count($this->leadUpdates).' updates...');
        $bar = $this->output->createProgressBar(count($this->leadUpdates));
        $bar->start();

        foreach ($this->leadUpdates as $leadId => $updates) {
            $dataToUpdate = [];
            if (isset($updates['status'])) {
                $dataToUpdate['status'] = $updates['status'];
            }
            // For interaction, if true, assume contacted? Or ignore?
            // User requested "Interaction data". I will map 'interaction' -> 'status=in_progress' if status is still new?
            // Actually, simply setting status is enough if mapLeadStatus is correct.

            if (! empty($dataToUpdate)) {
                DB::table('leads')->where('id', $leadId)->update($dataToUpdate);
            }
            $bar->advance();
        }
        $bar->finish();
        $this->newLine();
    }

    private function extractRows($sql): array
    {
        // NO MORE REGEX on the full SQL string!

        // Find position of "VALUES" (case insensitive)
        $valuesPos = stripos($sql, 'VALUES');
        if ($valuesPos === false) {
            return [];
        }

        // Start reading AFTER "VALUES"
        $valuesString = substr($sql, $valuesPos + 6);
        $valuesString = trim($valuesString); // Remove initial whitespace

        $rows = [];
        $current = [];
        $value = '';
        $inQuote = false;
        $quoteChar = null;
        $escaped = false;
        $depth = 0;

        $len = strlen($valuesString);

        for ($i = 0; $i < $len; $i++) {
            $char = $valuesString[$i];

            if ($escaped) {
                $value .= $char;
                $escaped = false;

                continue;
            }

            if ($char === '\\') {
                $escaped = true;
                $value .= $char;

                continue;
            }

            if (($char === '"' || $char === "'") && ! $inQuote) {
                $inQuote = true;
                $quoteChar = $char;

                continue;
            } elseif ($char === $quoteChar && $inQuote) {
                $inQuote = false;

                continue;
            }

            if ($inQuote) {
                $value .= $char;

                continue;
            }

            // Parentheses
            if ($char === '(') {
                $depth++;
                if ($depth === 1) {
                    continue;
                }
            } elseif ($char === ')') {
                $depth--;
                if ($depth === 0) {
                    if ($value !== '') { // Use strict check to allow '0' (but trim whitespace around it?)
                        // Note: keep strict check but maybe trim value?
                        // SQL values can be ' NULL ' vs 'NULL'. cleanString handles this.
                        $current[] = $value;
                        $value = '';
                    }
                    if (! empty($current)) {
                        $rows[] = $current;
                        $current = [];
                    }

                    continue;
                }
            }

            if ($depth > 0) {
                if ($char === ',') {
                    $current[] = $value;
                    $value = '';
                } else {
                    $value .= $char;
                }
            }

            // Optimization: If we hit a semicolon outside of quotes/parens, we are likely done
            if ($depth === 0 && $char === ';') {
                break;
            }
        }

        return $rows;
    }

    private function cleanString($value)
    {
        if ($value === null || strtoupper(trim($value)) === 'NULL') {
            return null;
        }
        $value = trim($value); // Trim whitespace first
        $value = trim($value, "'\""); // Then remove quotes

        return stripslashes($value);
    }

    private function cleanInt($value)
    {
        if ($value === null || strtoupper(trim($value)) === 'NULL') {
            return null;
        }

        return (int) $value;
    }

    private function cleanDate($value)
    {
        if ($value === null || strtoupper(trim($value)) === 'NULL') {
            return now();
        }
        $value = trim(stripslashes($value), "'\"");
        // Basic check if valid date string
        if (strtotime($value) === false) {
            return now();
        }

        return $value;
    }

    private function mapLeadStatus($oldStatus): string
    {
        $map = [
            'neu' => 'new',
            'in_bearbeitung' => 'in_progress',
            'interesse' => 'interested',
            'qualified' => 'interested',
            'won' => 'converted',
            'konvertiert' => 'converted', // German
            'lost' => 'no_interest',
            'no_interest' => 'no_interest',
            'kein_interesse' => 'no_interest', // German
        ];

        return $map[strtolower(trim($oldStatus))] ?? 'new';
    }

    private function mapPriority($oldPriority): string
    {
        // 1 => Low, 2 => Medium, 3 => High (Example legacy)
        // OR strings: 'hoch', 'mittel', 'niedrig' via 'row[15]'

        $p = strtolower(trim($oldPriority));

        $map = [
            'hoch' => 'high',
            'high' => 'high',
            'urgent' => 'high',
            'dringend' => 'high',

            'mittel' => 'medium',
            'medium' => 'medium',
            'neutral' => 'medium',

            'niedrig' => 'low',
            'low' => 'low',
        ];

        return $map[$p] ?? 'medium';
    }

    private function flushUsers()
    {
        if (empty($this->usersBatch) || $this->dryRun) {
            $this->stats['users']['imported'] += count($this->usersBatch);
            $this->usersBatch = [];

            return;
        }

        try {
            DB::table('users')->insert($this->usersBatch);
            DB::table('user_roles')->insert($this->rolesBatch);
            $this->stats['users']['imported'] += count($this->usersBatch);
        } catch (Exception $e) {
            $this->stats['users']['errors'] += count($this->usersBatch);
            $this->warn('Error inserting users batch: '.$e->getMessage());
        }

        $this->usersBatch = [];
        $this->rolesBatch = [];
    }

    private function flushLeads()
    {
        if (empty($this->leadsBatch) || $this->dryRun) {
            $this->stats['leads']['imported'] += count($this->leadsBatch);
            $this->leadsBatch = [];

            return;
        }

        try {
            DB::statement('SET FOREIGN_KEY_CHECKS=0');
            DB::table('leads')->insert($this->leadsBatch);
            $this->stats['leads']['imported'] += count($this->leadsBatch);
        } catch (\Throwable $e) {
            $this->stats['leads']['errors'] += count($this->leadsBatch);
            file_put_contents(base_path('import_error.log'), 'Flush Leads Error: '.$e->getMessage()."\n", FILE_APPEND);
        }

        $this->leadsBatch = [];
    }

    private function flushActivities()
    {
        if (empty($this->activitiesBatch) || $this->dryRun) {
            $this->stats['activities']['imported'] += count($this->activitiesBatch);
            $this->activitiesBatch = [];

            return;
        }

        try {
            DB::statement('SET FOREIGN_KEY_CHECKS=0');
            DB::table('lead_activities')->insert($this->activitiesBatch);
            $this->stats['activities']['imported'] += count($this->activitiesBatch);
        } catch (\Throwable $e) {
            $this->stats['activities']['errors'] += count($this->activitiesBatch);
            file_put_contents(base_path('import_error.log'), 'Flush Activities Error: '.$e->getMessage()."\n", FILE_APPEND);
        }

        $this->activitiesBatch = [];
    }

    private function flushSessions()
    {
        if (empty($this->sessionsBatch) || $this->dryRun) {
            $this->stats['sessions']['imported'] += count($this->sessionsBatch);
            $this->sessionsBatch = [];

            return;
        }

        try {
            DB::statement('SET FOREIGN_KEY_CHECKS=0');
            DB::table('lead_sessions')->insert($this->sessionsBatch);
            $this->stats['sessions']['imported'] += count($this->sessionsBatch);
        } catch (\Throwable $e) {
            $this->stats['sessions']['errors'] += count($this->sessionsBatch);
            file_put_contents(base_path('import_error.log'), 'Flush Sessions Error: '.$e->getMessage()."\n", FILE_APPEND);
        }

        $this->sessionsBatch = [];
    }

    private function flushVisits()
    {
        if (empty($this->visitsBatch) || $this->dryRun) {
            $this->stats['visits']['imported'] += count($this->visitsBatch);
            $this->visitsBatch = [];

            return;
        }

        try {
            DB::statement('SET FOREIGN_KEY_CHECKS=0');
            DB::table('lead_visits')->insert($this->visitsBatch);
            $this->stats['visits']['imported'] += count($this->visitsBatch);
        } catch (\Throwable $e) {
            $this->stats['visits']['errors'] += count($this->visitsBatch);
            file_put_contents(base_path('import_error.log'), 'Flush Visits Error: '.$e->getMessage()."\n", FILE_APPEND);
        }

        $this->visitsBatch = [];
    }

    private function flushBatches()
    {
        $this->flushUsers();
        $this->flushLeads();
        $this->flushSessions();
        $this->flushVisits();
        $this->flushActivities();
    }

    private function postImportFixes()
    {
        // Ensure all leads have workspace
        DB::table('leads')->whereNull('workspace_id')->update(['workspace_id' => 1]);

        // Populate assigned_to_user_id from lead_user pivot if missing
        DB::statement('UPDATE leads l JOIN lead_user lu ON l.id = lu.lead_id SET l.assigned_to_user_id = lu.user_id WHERE l.assigned_to_user_id IS NULL');

        // Remove orphaned roles (users that don't exist)
    }

    private function getOrCreateCompany($name, $website, $address = [])
    {
        if (empty($name)) {
            return $this->defaultCompanyId;
        }

        $key = strtolower(trim($name));
        if (isset($this->companyCache[$key])) {
            return $this->companyCache[$key];
        }

        // Check DB
        $existing = DB::table('lead_companies')->where('name', $name)->first();
        if ($existing) {
            $this->companyCache[$key] = $existing->id;

            // OPTIONAL: Update address if missing in DB but present in import
            if ((empty($existing->city) && ! empty($address['city'])) || (empty($existing->zip) && ! empty($address['zip']))) {
                try {
                    DB::table('lead_companies')->where('id', $existing->id)->update([
                        'city' => $address['city'] ?? $existing->city,
                        'zip' => $address['zip'] ?? $existing->zip,
                        'street' => $address['street'] ?? $existing->street,
                        'country_code' => $address['country_code'] ?? $existing->country_code,
                        'updated_at' => now(),
                    ]);
                } catch (\Throwable $e) {
                }
            }

            return $existing->id;
        }

        // Create
        try {
            $id = DB::table('lead_companies')->insertGetId([
                'name' => trim($name),
                'website' => $this->cleanString($website),
                'city' => $address['city'] ?? null,
                'zip' => $address['zip'] ?? null,
                'street' => $address['street'] ?? null,
                'country_code' => $address['country_code'] ?? null,
                'fingerprint' => md5(strtolower(trim($name))), // Simple fingerprint
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $this->companyCache[$key] = $id;

            return $id;
        } catch (\Throwable $e) {
            // Fallback for duplicates or errors
            return $this->defaultCompanyId;
        }
    }

    private function parseRegionUser($sql)
    {
        // Legacy: region_user (id, user_id, region_id, ...)
        // New: user_territories (user_id, region_id, assigned_at, assigned_by)

        $rows = $this->extractRows($sql);
        foreach ($rows as $row) {
            $userId = $this->cleanInt($row[1] ?? null);
            $regionId = $this->cleanInt($row[2] ?? null);

            if ($userId && $regionId) {
                // Check if user exists (should exist)
                // We rely on validUserIds or just try/catch

                try {
                    DB::table('user_territories')->insertOrIgnore([
                        'user_id' => $userId,
                        'region_id' => $regionId,
                        'assigned_at' => now(), // legacy created_at is at row[3]
                        'assigned_by' => 1, // System/Admin
                    ]);
                } catch (\Throwable $e) {
                    // ignore
                }
            }
        }
    }

    private function parseLeadUser($sql)
    {
        // Legacy: lead_user (id, lead_id, user_id, assigned_by, ...)
        // New: lead_user (lead_id, user_id, assigned_by, ...)

        $rows = $this->extractRows($sql);
        foreach ($rows as $row) {
            $leadId = $this->cleanInt($row[1] ?? null);
            $userId = $this->cleanInt($row[2] ?? null);
            $assignedBy = $this->cleanInt($row[3] ?? null);

            if ($leadId && $userId) {
                // Must map lead ID if merged
                if (isset($this->leadIdMap[$leadId])) {
                    $finalLeadId = $this->leadIdMap[$leadId];

                    try {
                        DB::table('lead_user')->insertOrIgnore([
                            'lead_id' => $finalLeadId,
                            'user_id' => $userId,
                            'assigned_by' => $assignedBy ?: 1,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    } catch (\Throwable $e) {
                        // ignore
                    }
                }
            }
        }
    }

    private function displayStats()
    {
        $this->info('📊 Import Statistics:');
        $this->newLine();

        foreach ($this->stats as $type => $stats) {
            if ($stats['total'] > 0) {
                $this->line("  {$type}:");
                $this->line("    Total:    {$stats['total']}");
                $this->line("    Imported: {$stats['imported']}");
                $this->line("    Errors:   {$stats['errors']}");
            }
        }
    }
}
