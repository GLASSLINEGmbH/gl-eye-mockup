<?php

declare(strict_types=1);

namespace Src\Application\Offer\QueryHandlers;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Src\Application\Offer\Queries\GetAllOffersQuery;
use Src\Domain\Offer\Repositories\OfferRepositoryInterface;

final readonly class GetAllOffersHandler
{
    public function __construct(
        private OfferRepositoryInterface $offerRepository,
    ) {}

    public function handle(GetAllOffersQuery $query): LengthAwarePaginator
    {
        $filters = [];
        $user = auth()->user();

        // Enforce permission scope:
        // - Super Admins and users with `offers.view-all` see all offers (no user_id filter)
        // - Everyone else is restricted to their own offers
        $canViewAll = $user && ($user->can('offers.view-all') || $user->hasRole('Super Admin'));
        $userId = $canViewAll ? null : $user?->id;

        if ($query->workspaceId) {
            $filters['workspace_id'] = $query->workspaceId;
        }
        if ($query->customerId) {
            $filters['customer_id'] = $query->customerId;
        }
        if ($query->status) {
            $filters['status'] = $query->status;
        }
        if ($userId) {
            $filters['user_id'] = $userId;
        }
        if ($query->number) {
            $filters['number'] = $query->number;
        }
        if ($query->salesStage) {
            $filters['sales_stage'] = $query->salesStage;
        }
        if ($query->sort) {
            $filters['sort'] = $query->sort;
        }

        return $this->offerRepository->getAllPaginated($filters, $query->perPage);
    }
}
