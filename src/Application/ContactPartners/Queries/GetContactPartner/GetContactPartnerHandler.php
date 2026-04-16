<?php

declare(strict_types=1);

namespace Src\Application\ContactPartners\Queries\GetContactPartner;

use Src\Application\Bus\QueryHandler;
use Src\Application\ContactPartners\Data\ContactPartnerDTO;
use Src\Domain\ContactPartners\Exceptions\ContactPartnerNotFoundException;
use Src\Domain\ContactPartners\Repositories\ContactPartnerRepositoryInterface;

/**
 * Handler for GetContactPartnerQuery.
 *
 * Retrieves a single contact partner by their ID.
 */
final readonly class GetContactPartnerHandler implements QueryHandler
{
    public function __construct(
        private ContactPartnerRepositoryInterface $contactPartnerRepository,
    ) {}

    public function handle(GetContactPartnerQuery $query): ContactPartnerDTO
    {
        $contactPartner = $this->contactPartnerRepository->findById($query->contactPartnerId);

        if ($contactPartner === null) {
            throw new ContactPartnerNotFoundException($query->contactPartnerId);
        }

        return ContactPartnerDTO::fromEntity($contactPartner);
    }
}
