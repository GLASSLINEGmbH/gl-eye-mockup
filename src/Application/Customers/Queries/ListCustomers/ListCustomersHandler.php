<?php

declare(strict_types=1);

namespace Src\Application\Customers\Queries\ListCustomers;

use Src\Application\Bus\QueryHandler;
use Src\Domain\Customers\Repositories\CustomerRepositoryInterface;

final readonly class ListCustomersHandler implements QueryHandler
{
    public function __construct(
        private CustomerRepositoryInterface $customerRepository
    ) {}

    public function handle(ListCustomersQuery $query): array
    {
        if ($query->workspaceId && $query->suggested) {
            return [
                'customers' => $this->customerRepository->getSuggestedByWorkspace($query->workspaceId),
                'stats' => [],
            ];
        }

        return [
            'customers' => $this->customerRepository->paginateWithFilters($query),
            'stats' => $this->customerRepository->getStatistics($query->workspaceId, $query->countryId, $query->restrictToUserId),
        ];
    }
}
