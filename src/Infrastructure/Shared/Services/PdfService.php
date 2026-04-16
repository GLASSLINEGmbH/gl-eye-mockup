<?php

namespace Src\Infrastructure\Shared\Services;

use Spatie\Browsershot\Browsershot;
use Spatie\LaravelPdf\Facades\Pdf;
use Spatie\LaravelPdf\PdfBuilder;

class PdfService
{
    public function create(string $view, array $data = []): PdfBuilder
    {
        return Pdf::view($view, $data)
            ->format('A4')
            ->margins(40, 15, 17, 15)
            ->withBrowsershot(function (Browsershot $browsershot) {
                $browsershot
                    ->writeOptionsToFile()
                    ->noSandbox()
                    ->setOption('args', ['--no-sandbox', '--disable-setuid-sandbox', '--disable-dev-shm-usage']);
            });
    }
}
