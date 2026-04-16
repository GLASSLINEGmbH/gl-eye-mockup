<?php

namespace Src\Application\TermsPackages\Commands;

final readonly class DeleteTermsPackageCommand
{
    public function __construct(
        public int $workspaceId,
        public int $id
    ) {}
}
