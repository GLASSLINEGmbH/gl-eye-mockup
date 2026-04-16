<?php

declare(strict_types=1);

namespace Src\Application\Offer\Queries;

use Src\Application\Bus\Query;

/**
 * Query to retrieve all initial data needed for the offer creation/editing wizard.
 */
final readonly class GetOfferWizardInitialDataQuery extends Query
{
    public function __construct(
        public int $workspaceId,
        public ?int $offerId = null,
        public ?int $systemId = null,
        public ?int $activeStep = 1,
    ) {}
}
