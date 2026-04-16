<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Process;
use Src\Domain\Country\Entities\Country;

class GeocodeAllCountriesCommand extends Command
{
    protected $signature = 'customers:geocode-all-countries 
                            {--start-from= : Country code to start from}
                            {--single : Process only the starting country and exit}';

    protected $description = 'Sequentially process all countries: start dedicated container, geocode, stop container.';

    private const COUNTRY_PBFS = [
        'AT' => 'https://download.geofabrik.de/europe/austria-latest.osm.pbf',
        'CH' => 'https://download.geofabrik.de/europe/switzerland-latest.osm.pbf',
        'DE' => 'https://download.geofabrik.de/europe/germany-latest.osm.pbf',
        'FR' => 'https://download.geofabrik.de/europe/france-latest.osm.pbf',
        'IT' => 'https://download.geofabrik.de/europe/italy-latest.osm.pbf',
        'PL' => 'https://download.geofabrik.de/europe/poland-latest.osm.pbf',
        'CZ' => 'https://download.geofabrik.de/europe/czech-republic-latest.osm.pbf',
        'SK' => 'https://download.geofabrik.de/europe/slovakia-latest.osm.pbf',
        'SI' => 'https://download.geofabrik.de/europe/slovenia-latest.osm.pbf',
        'HU' => 'https://download.geofabrik.de/europe/hungary-latest.osm.pbf',
        'RO' => 'https://download.geofabrik.de/europe/romania-latest.osm.pbf',
        'BG' => 'https://download.geofabrik.de/europe/bulgaria-latest.osm.pbf',
        'HR' => 'https://download.geofabrik.de/europe/croatia-latest.osm.pbf',
        'NL' => 'https://download.geofabrik.de/europe/netherlands-latest.osm.pbf',
        'BE' => 'https://download.geofabrik.de/europe/belgium-latest.osm.pbf',
        'LU' => 'https://download.geofabrik.de/europe/luxembourg-latest.osm.pbf',
    ];

    public function handle()
    {
        $this->info('🚀 Starting Multi-Country Geocoding Sequence with Persistent Containers...');

        $startFrom = $this->option('start-from');
        $singleMode = $this->option('single');
        $started = $startFrom ? false : true;

        foreach (self::COUNTRY_PBFS as $code => $url) {
            if (! $started) {
                if ($code === $startFrom) {
                    $started = true;
                } else {
                    $this->info("Skipping {$code}...");

                    continue;
                }
            }

            $this->processCountry($code, $url);

            if ($singleMode) {
                $this->info("🛑 Single mode active. Stopping after {$code}.");
                break;
            }
        }

        $this->info('✅ All countries processed!');
    }

    private function processCountry(string $code, string $url)
    {
        $this->newLine();
        $this->info('============================================');
        $this->info("🌍 Processing Country: {$code}");
        $this->info('============================================');

        // 1. Check if we have customers for this country (Physical address)
        $count = \Src\Domain\Customers\Entities\Customer::whereHas('addresses', function ($q) use ($code) {
            $q->whereHas('country', fn ($q2) => $q2->where('code', $code));
        })
            ->count();

        if ($count === 0) {
            $this->warn("No customers needing geocoding for {$code}. Skipping.");

            return;
        }

        $this->info("Found {$count} customers needing geocoding.");

        // Container config
        $containerName = 'nominatim-'.strtolower($code);
        $volumeName = 'nominatim-data-'.strtolower($code);
        $startScriptHostPath = base_path('docker/nominatim/start.sh');

        // Fix: 'docker ps' filter for port needs valid syntax or just simplified check
        // Also fix entrypoint: Using --entrypoint with arguments is tricky in string form.
        // Better to use default entrypoint or pass args via CMD, but here we override entrypoint.
        // We will mount the script and call it directly.

        // 2. Stop any existing Nominatim on port 8081
        $this->stopConflictingContainers();

        // 3. Start or Resume the specific country container
        if ($this->containerExists($containerName)) {
            $this->info("🚀 Starting existing container: {$containerName}...");
            $this->runShell("docker start {$containerName}");
        } else {
            $this->info("🆕 Creating new container: {$containerName} (First run might take time)...");

            // Fix: Entrypoint should clear the default and we pass the command as CMD or use basic bash
            // The issue "stat /bin/bash /custom_start.sh: no such file" means it treated the whole string as binary path.
            // We use --entrypoint /bin/bash and pass the script as argument.
            $cmd = 'docker run -d '.
                   "--name {$containerName} ".
                   '-p 8081:8080 '.
                   "-e PBF_URL={$url} ".
                   '-e PBF_PATH=/nominatim/data.osm.pbf '. // Explicitly set PBF_PATH
                   '-e NOMINATIM_PASSWORD=secret '.
                   '-e THREADS=4 '.
                   '--shm-size=1gb '.
                   "-v {$volumeName}:/var/lib/postgresql/14/main ".
                   "-v \"{$startScriptHostPath}:/custom_start.sh\" ".
                   '--entrypoint /bin/bash '.  // Correct entrypoint
                   '--network catalog-remake_appnet '.
                   'mediagis/nominatim:4.4 '.
                   '/custom_start.sh';          // Argument to entrypoint

            $this->runShell($cmd);
        }

        // 4. Wait for Readiness
        $this->waitForNominatim();

        // 5. Run Geocoding Command
        $this->info("📍 Geocoding customers in {$code}...");

        // Point to the dedicated container
        config(['services.nominatim.url' => 'http://localhost:8081']);

        try {
            $this->call('customers:geocode', [
                '--country' => $code,
                '--force' => true,
            ]);
        } catch (\Exception $e) {
            $this->error("Geocoding failed for {$code}: ".$e->getMessage());
        }

        // 6. Stop the container (to free up port 8081 for the next one)
        $this->info("🛑 Stopping container {$containerName}...");
        $this->runShell("docker stop {$containerName}");

        $this->info("✅ Finished {$code}");
    }

    private function stopConflictingContainers()
    {
        // Find containers using port 8081 or general 'nominatim' tag
        // Simple approach: try to stop 'nominatim' (the compose one) and any we just created
        $this->info('Checking for conflicting containers on port 8081...');

        // Stop default compose service if running
        $this->runShell('docker compose stop nominatim');

        // Find any container binding 8081 and stop it
        $running = $this->runShell('docker ps --format "{{.Names}}" --filter "publish=8081"');
        if ($running) {
            foreach (explode("\n", trim($running)) as $name) {
                if ($name) {
                    $this->info("Stopping conflicting container: {$name}");
                    $this->runShell("docker stop {$name}");
                }
            }
        }
    }

    private function containerExists(string $name): bool
    {
        $result = $this->runShell("docker ps -a --filter \"name=^{$name}$\" --format '{{.Names}}'");

        return trim($result) === $name;
    }

    private function waitForNominatim()
    {
        $this->info('⏳ Waiting for Nominatim to be ready...');
        $start = time();

        while (true) {
            $status = $this->runShell('curl -s -o /dev/null -w "%{http_code}" http://localhost:8081/status.php');

            if (trim($status) === '200') {
                $this->info('✅ Nominatim is UP!');
                break;
            }

            if (time() - $start > 7200) { // 2 hour timeout (imports can be slow)
                $this->error('Timeout waiting for Nominatim.');
                exit(1);
            }

            echo '.';
            sleep(10);
        }
    }

    private function runShell(string $cmd)
    {
        $result = Process::run($cmd);
        if ($result->failed()) {
            // If stopping a container that isn't running, ignore
            if (str_contains($cmd, 'stop') && str_contains($result->errorOutput(), 'No such container')) {
                return;
            }
            // For curl checks
            if (str_contains($cmd, 'curl')) {
                return '000';
            }

            $this->warn('Command warning: '.$result->errorOutput());
        }

        return $result->output();
    }
}
