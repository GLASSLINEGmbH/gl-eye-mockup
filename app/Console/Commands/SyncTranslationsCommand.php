<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Symfony\Component\Process\Process;

class SyncTranslationsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:i18n-sync 
                            {--import-frontend : Merge existing TS translations back into PHP (One-time consolidation)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Synchronize PHP translation files with Frontend TypeScript files.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $langPath = lang_path();
        $jsLocalesPath = resource_path('js/locales');

        $this->info('Starting translation synchronization...');

        // 1. Get all Available Locales from lang/ directory
        $locales = collect(File::directories($langPath))->map(fn ($path) => basename($path));

        $this->info('Found locales: '.$locales->implode(', '));

        foreach ($locales as $locale) {
            $this->processLocale($locale, $langPath, $jsLocalesPath);
        }

        $this->info('Synchronization complete!');
    }

    protected function processLocale(string $locale, string $langPath, string $jsLocalesPath)
    {
        $this->line("Processing locale: [{$locale}]");

        $phpLocalePath = "{$langPath}/{$locale}";
        $tsLocalePath = "{$jsLocalesPath}/{$locale}";

        // Ensure JS directory exists
        if (! File::exists($tsLocalePath)) {
            File::makeDirectory($tsLocalePath, 0755, true);
        }

        // Get all PHP files in this locale
        $phpFiles = collect(File::files($phpLocalePath))->map(fn ($file) => $file->getFilename());

        // Also check if there are TS files that DON'T have a matching PHP file (orphans), if we are importing
        if ($this->option('import-frontend')) {
            // In import mode, we also look at TS files to ensure we capture them even if PHP doesn't exist
            $tsFiles = collect(File::files($tsLocalePath))->map(fn ($file) => $file->getFilename());
            $allFiles = $phpFiles->merge($tsFiles->map(fn ($f) => str_replace('.ts', '.php', $f)))->unique();
        } else {
            $allFiles = $phpFiles;
        }

        $modules = [];

        foreach ($allFiles as $filename) {
            $basename = pathinfo($filename, PATHINFO_FILENAME);
            $phpFile = "{$phpLocalePath}/{$basename}.php";

            // If the filename is 'index', we avoid naming the TS file 'index.ts'
            // because it would conflict with the aggregator index.ts
            $tsBasename = ($basename === 'index') ? '_index' : $basename;
            $tsFile = "{$tsLocalePath}/{$tsBasename}.ts";

            // -- IMPORT MODE: TS -> PHP --
            // If the flag is set, we read TS and merge it INTO PHP first
            if ($this->option('import-frontend')) {
                if (File::exists($tsFile)) {
                    $this->importFromFrontend($tsFile, $phpFile, $basename);
                }
            }

            // -- EXPORT MODE: PHP -> TS --
            // Always runs to finalize the sync (PHP is master)
            if (File::exists($phpFile)) {
                $translations = require $phpFile;

                // If it's not an array (e.g. just a return string?), skip or handle
                if (is_array($translations)) {
                    $this->exportToFrontend($translations, $tsFile);
                    $modules[$basename] = $tsBasename; // key: original name, value: TS filename
                }
            }
        }

        // Regenerate index.ts for this locale
        $this->generateIndexFile($modules, $tsLocalePath);
    }

    protected function importFromFrontend(string $tsFile, string $phpFile, string $basename)
    {
        $this->line("  <- Importing from Frontend: {$basename}.ts");

        // Call Node helper to parse TS
        $nodeScript = resource_path('js/scripts/extract-locales.js');

        // Escape paths for safe shell execution on Windows/Linux
        $process = new Process(['node', $nodeScript, $tsFile]);
        $process->run();

        if (! $process->isSuccessful()) {
            $this->error("     Failed to parse TS file: {$process->getErrorOutput()}");

            return;
        }

        $json = $process->getOutput();
        $tsData = json_decode($json, true);

        if (! is_array($tsData)) {
            $this->warn("     No valid data found in {$basename}.ts");

            return;
        }

        // Load existing PHP data if valid
        $phpData = [];
        if (File::exists($phpFile)) {
            $phpData = require $phpFile;
            if (! is_array($phpData)) {
                $phpData = [];
            }
        }

        // Merge TS data into PHP data
        // We use array_replace_recursive so TS acts as a layer...
        // BUT wait, user wants to SAVE MISSING KEYS.
        // If PHP has 'foo' => 'bar' and TS has 'foo' => 'baz', which wins?
        // Usually PHP is Master. So we only want to add MISSING keys.
        // So we merge PHP *over* TS.
        // Merged = TS + PHP (PHP overwrites TS).
        $mergedData = array_replace_recursive($tsData, $phpData);

        // Sort keys alphabetically for cleanliness
        ksort($mergedData);

        // Write back to PHP file
        $exported = var_export($mergedData, true);

        // Format the output neatly (standard Laravel clean style)
        // var_export uses array(), we want [] usually, but standard var_export is safe.
        // Let's replace array( with [ and ) with ] for modern PHP style if straightforward,
        // but strict var_export is safer.
        // Let's stick to valid PHP return.

        $content = "<?php\n\ndeclare(strict_types=1);\n\nreturn {$exported};\n";

        // Initial cleanup for simpler syntax (optional but nice)
        // UNSAFE to do global replace of ) with ] as it breaks function calls like declare()
        // $content = str_replace(array("array (", ")"), array("[", "]"), $content);

        File::put($phpFile, $content);
        $this->info("     Updated {$basename}.php");
    }

    protected function exportToFrontend(array $translations, string $tsFile)
    {
        // $this->line("  -> Exporting to Frontend: " . basename($tsFile));

        $json = json_encode($translations, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

        $content = "export default {$json};\n";

        File::put($tsFile, $content);
    }

    protected function generateIndexFile(array $modules, string $tsLocalePath)
    {
        $lines = [];
        $exports = [];

        foreach ($modules as $basename => $tsBasename) {
            $lines[] = "import {$basename} from './{$tsBasename}';";
            $exports[] = "    {$basename},";
        }

        $content = implode("\n", $lines)."\n\n";
        $content .= "export default {\n".implode("\n", $exports)."\n};\n\n";
        $content .= "// Hot Module Replacement - reload when any locale module changes\n";
        $content .= "if (import.meta.hot) {\n    import.meta.hot.accept();\n}\n";

        File::put($tsLocalePath.'/index.ts', $content);
        $this->line('  Updated index.ts');
    }
}
