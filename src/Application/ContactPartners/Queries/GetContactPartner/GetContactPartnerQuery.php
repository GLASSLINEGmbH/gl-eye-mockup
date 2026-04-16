<?php

declare(strict_types=1);

namespace Src\Application\ContactPartners\Queries\GetContactPartner;

use Src\Application\Bus\Query;
use Src\Domain\ContactPartners\ValueObjects\ContactPartnerId;

/**
 * Query to get a single contact partner by ID.
 */
final readonly class GetContactPartnerQuery extends Query
{
    public function __construct(
        public ContactPartnerId $contactPartnerId,
    ) {}
}
