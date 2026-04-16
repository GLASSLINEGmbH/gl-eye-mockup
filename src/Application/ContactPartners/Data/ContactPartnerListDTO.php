<?php

declare(strict_types=1);

namespace Src\Application\ContactPartners\Data;

/**
 * Data transfer object for paginated contact partner list results.
 */
final readonly class ContactPartnerListDTO
{
    /**
     * @param  array<ContactPartnerDTO>  $contactPartners
     */
    public function __construct(
        public array $contactPartners,
        public int $total,
        public int $perPage,
        public int $currentPage,
        public int $lastPage,
    ) {}
}
