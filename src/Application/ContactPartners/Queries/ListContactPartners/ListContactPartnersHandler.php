<?php

declare(strict_types=1);

namespace Src\Application\ContactPartners\Queries\ListContactPartners;

use Src\Application\Bus\QueryHandler;
use Src\Application\ContactPartners\Data\ContactPartnerDTO;
use Src\Application\ContactPartners\Data\ContactPartnerListDTO;
use Src\Domain\ContactPartners\Repositories\ContactPartnerRepositoryInterface;

/**
 * Handler for ListContactPartnersQuery.
 *
 * Retrieves a paginated list of contact partners with optional filtering.
 */
final readonly class ListContactPartnersHandler implements QueryHandler
{
    public function __construct(
        private ContactPartnerRepositoryInterface $contactPartnerRepository,
    ) {}

    public function handle(ListContactPartnersQuery $query): ContactPartnerListDTO
    {
        // Fetch paginated results from repository
        $result = $this->contactPartnerRepository->findByWorkspacePaginated(
            workspaceId: $query->workspaceId,
            search: $query->search,
            page: $query->page,
            perPage: $query->perPage,
            sortBy: $query->sortBy,
            sortDirection: $query->sortDirection,
        );

        // Transform domain entities to DTOs
        $contactPartnerDTOs = array_map(
            fn ($contactPartner) => ContactPartnerDTO::fromEntity($contactPartner),
            $result->items()
        );

        return new ContactPartnerListDTO(
            contactPartners: $contactPartnerDTOs,
            total: $result->total(),
            perPage: $result->perPage(),
            currentPage: $result->page(),
            lastPage: $result->totalPages(),
        );
    }
}
