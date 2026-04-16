<?php

declare(strict_types=1);

namespace Src\Application\Leads\Commands;

use Illuminate\Http\UploadedFile;

final readonly class UploadLeadFileCommand
{
    public function __construct(
        public int $leadId,
        public int $workspaceId,
        public int $userId,
        public UploadedFile $file
    ) {}
}
