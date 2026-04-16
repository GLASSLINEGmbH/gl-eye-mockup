<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\File;

class CheckMissingTranslationsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:i18n-check 
                            {locale=de : The locale to check against (default: de)}
                            {--fix : Automatically add missing keys to the PHP file}
                            {--prune : Automatically remove extra keys from the PHP file}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Scan frontend files for Missing Translation Keys and optionally fix them.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $locale = $this->argument('locale');
        $fix = $this->option('fix');

        $this->info("Checking for missing/untranslated keys against locale: [{$locale}]");

        // 1. Load PHP Translations (Source of Truth)
        $phpData = $this->loadPhpData($locale);
        $phpKeys = array_keys($phpData);
        $this->info('Loaded '.count($phpKeys).' translation keys from PHP.');

        // 2. Scan Frontend Files for usage
        $frontendKeys = $this->scanFrontendKeys();

        // 3. Find Missing Keys (Used in code but not in PHP)
        $missingKeys = array_values(array_diff($frontendKeys, $phpKeys));

        // 4. Find Extra Keys (In PHP but not used in code)
        $extraKeys = array_values(array_diff($phpKeys, $frontendKeys));

        // 5. Find Placeholders (In PHP but value matches key pattern, meaning untranslated)
        $placeholders = [];
        foreach ($phpData as $key => $value) {
            // Pattern like "offers.foo.bar"
            if ($value === $key) {
                $placeholders[] = $key;
            }
        }

        if (empty($missingKeys) && empty($placeholders) && empty($extraKeys)) {
            $this->info('✅ Great job! No missing, placeholder, or extra translations found.');

            return 0;
        }

        if (! empty($missingKeys)) {
            $this->error('❌ Found '.count($missingKeys).' missing translations (absent from PHP):');
            $this->table(['Missing Key'], collect($missingKeys)->map(fn ($k) => [$k])->toArray());
        }

        if (! empty($placeholders)) {
            $this->warn('⚠️ Found '.count($placeholders).' placeholder translations (untranslated):');
            $this->table(['Placeholder Key'], collect($placeholders)->map(fn ($k) => [$k])->toArray());
        }

        if (! empty($extraKeys)) {
            $this->info('ℹ️ Found '.count($extraKeys).' extra translations (present in PHP but not used in frontend):');
            if ($this->option('verbose')) {
                $this->table(['Extra Key'], collect($extraKeys)->map(fn ($k) => [$k])->toArray());
            } else {
                $this->line('Run with -v to see the full list of '.count($extraKeys).' extra keys.');
            }
        }

        if ($fix && ! empty($missingKeys)) {
            if ($this->confirm('Do you want to add the '.count($missingKeys).' missing keys to the PHP files?', true)) {
                $this->addMissingKeys($missingKeys, $locale);
                $this->info("✅ Added missing keys. run 'npm run i18n:sync' to update frontend.");
            }
        } elseif ($this->option('prune') && ! empty($extraKeys)) {
            if ($this->confirm('Do you want to REMOVE '.count($extraKeys).' extra keys from the PHP files? (DANGEROUS: ensure backup or git commit)', false)) {
                $this->removeExtraKeys($extraKeys, $locale);
                $this->info("✅ Removed extra keys. run 'npm run i18n:sync' to update frontend.");
            }
        } else {
            $this->info('Run with --fix to add missing keys or --prune to remove unused keys.');
        }

        return (! empty($missingKeys) || ! empty($placeholders)) ? 1 : 0;
    }

    protected function addMissingKeys(array $keys, string $locale)
    {
        $langPath = lang_path($locale);

        // Group by file: 'auth.failed' -> file 'auth', key 'failed'
        $grouped = [];
        foreach ($keys as $key) {
            $parts = explode('.', $key);
            $filename = array_shift($parts);
            $nestedKey = implode('.', $parts); // failed or foo.bar

            if (! empty($filename) && ! empty($nestedKey)) {
                $grouped[$filename][] = $nestedKey;
            }
        }

        foreach ($grouped as $filename => $newKeys) {
            $filePath = "{$langPath}/{$filename}.php";

            $data = [];
            if (File::exists($filePath)) {
                $data = require $filePath;
            }

            foreach ($newKeys as $key) {
                Arr::set($data, $key, $filename.'.'.$key); // Default value is the key itself
            }

            // Sort for tidiness
            ksort($data);

            $exported = var_export($data, true);
            $content = "<?php\n\ndeclare(strict_types=1);\n\nreturn {$exported};\n";
            File::put($filePath, $content);
            $this->line("Updated {$filename}.php");
        }
    }

    protected function removeExtraKeys(array $keys, string $locale)
    {
        $langPath = lang_path($locale);

        // Group by file
        $grouped = [];
        foreach ($keys as $key) {
            $parts = explode('.', $key);
            $filename = array_shift($parts);
            $nestedKey = implode('.', $parts);

            if (! empty($filename) && ! empty($nestedKey)) {
                $grouped[$filename][] = $nestedKey;
            }
        }

        foreach ($grouped as $filename => $toRemove) {
            $filePath = "{$langPath}/{$filename}.php";

            if (File::exists($filePath)) {
                $data = require $filePath;

                foreach ($toRemove as $key) {
                    Arr::forget($data, $key);
                }

                // Sort for tidiness
                ksort($data);

                $exported = var_export($data, true);
                $content = "<?php\n\ndeclare(strict_types=1);\n\nreturn {$exported};\n";
                File::put($filePath, $content);
                $this->line("Pruned {$filename}.php");
            }
        }
    }

    protected function loadPhpData(string $locale): array
    {
        $langPath = lang_path($locale);

        if (! File::exists($langPath)) {
            $this->error("Locale directory not found: {$langPath}");

            return [];
        }

        $files = File::files($langPath);
        $all = [];

        foreach ($files as $file) {
            $filename = $file->getFilenameWithoutExtension();
            $translations = require $file->getPathname();

            if (is_array($translations)) {
                $dotted = Arr::dot($translations);
                foreach ($dotted as $key => $val) {
                    $all["{$filename}.{$key}"] = $val;
                }
            }
        }

        return $all;
    }

    protected function loadPhpKeys(string $locale): array
    {
        return array_keys($this->loadPhpData($locale));
    }

    protected function scanFrontendKeys(): array
    {
        $keys = [];

        // 1. Scan Frontend (JS/Vue)
        $jsPath = resource_path('js');
        $jsFiles = File::allFiles($jsPath);

        $jsPatterns = [
            // $t('key') or t('key') or i18n.t('key')
            '/(\$t|[^a-zA-Z]t)\(\s*[\'"]([a-zA-Z0-9_\-\.]+)[\'"]\s*[),]/',
        ];

        foreach ($jsFiles as $file) {
            if (str_contains($file->getPathname(), 'locales')) {
                continue;
            }
            if (! in_array($file->getExtension(), ['vue', 'ts', 'js'])) {
                continue;
            }

            $content = $file->getContents();
            foreach ($jsPatterns as $pattern) {
                if (preg_match_all($pattern, $content, $matches)) {
                    if (! empty($matches[2])) {
                        foreach ($matches[2] as $match) {
                            $keys[] = $match;
                        }
                    }
                }
            }
        }

        // 2. Scan Backend (PHP - Presentation/Application/Infrastucture/Views)
        $phpPaths = [
            base_path('src'),
            base_path('app'),
            resource_path('views'),
        ];

        $phpPatterns = [
            // __('key') or trans('key') or trans_choice('key')
            '/(__|trans|trans_choice)\(\s*[\'"]([a-zA-Z0-9_\-\.]+)[\'"]\s*[),]/',
        ];

        foreach ($phpPaths as $path) {
            if (! File::isDirectory($path)) {
                continue;
            }
            $phpFiles = File::allFiles($path);
            foreach ($phpFiles as $file) {
                if ($file->getExtension() !== 'php') {
                    continue;
                }

                $content = $file->getContents();
                foreach ($phpPatterns as $pattern) {
                    if (preg_match_all($pattern, $content, $matches)) {
                        if (! empty($matches[2])) {
                            foreach ($matches[2] as $match) {
                                $keys[] = $match;
                            }
                        }
                    }
                }
            }
        }

        return array_unique($keys);
    }
}
