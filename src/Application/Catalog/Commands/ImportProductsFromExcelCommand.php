<?php

declare(strict_types=1);

namespace Src\Application\Catalog\Commands;

final readonly class ImportProductsFromExcelCommand
{
    public function __construct(
        public string $filePath,
        public string $systemCode,      // Maps to Collection slug (e.g., 'bal-hybrid')
        public string $componentType,   // Maps to Category slug (e.g., 'support-profile')
    ) {}
}
