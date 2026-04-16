<?php

namespace Src\Application\TermsPackages\Queries;

final readonly class GetTermsPackagesInitialDataQuery
{
    public function __construct(
        public int $workspaceId
    ) {}
}
