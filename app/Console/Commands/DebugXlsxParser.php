<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Src\Infrastructure\Catalog\Services\XlsxParserService;

class DebugXlsxParser extends Command
{
    protected $signature = 'catalog:debug-xlsx {file}';

    protected $description = 'Debug XLSX parsing for a specific file';

    public function handle()
    {
        $file = $this->argument('file');
        $parser = app(XlsxParserService::class);

        $this->info("Parsing: {$file}");
        $result = $parser->parseFile($file);

        $this->info('Headers: '.json_encode($result['headers']));
        $this->info('Total rows: '.count($result['rows']));

        if (count($result['rows']) > 0) {
            $this->info('First row:');
            $this->line(json_encode($result['rows'][0], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        } else {
            $this->error('No rows returned!');

            // Try raw parsing
            $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($file);
            $worksheet = $spreadsheet->getActiveSheet();
            $data = $worksheet->toArray();

            $this->info('Raw data rows: '.(count($data) - 1));
            $this->info('Raw headers: '.json_encode($data[0]));

            if (isset($data[1])) {
                $this->info('Raw first data row: '.json_encode($data[1]));
            }
        }

        return 0;
    }
}
