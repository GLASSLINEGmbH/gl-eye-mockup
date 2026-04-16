<?php

declare(strict_types=1);

namespace Src\Domain\Offer\Repositories;

use Illuminate\Support\Collection;
use Src\Domain\Offer\Entities\Offer;

interface OfferRepositoryInterface
{
    public function findById(int $id): ?Offer;

    public function findByOfferNo(string $offerNo): ?Offer;

    public function getAll(array $filters = []): Collection;

    public function getAllPaginated(array $filters, int $perPage): \Illuminate\Contracts\Pagination\LengthAwarePaginator;

    public function save(Offer $offer): void;

    public function delete(Offer $offer): void;

    public function generateOfferNumber(): string;

    // Analytics methods
    public function getAnalyticsSummary(\Src\Domain\Analytics\ValueObjects\DateRange $dateRange, ?int $workspaceId, ?int $userId = null): array;

    public function getOffersTrend(\Src\Domain\Analytics\ValueObjects\DateRange $dateRange, ?int $workspaceId, ?int $userId = null): Collection;

    public function getStatusDistribution(\Src\Domain\Analytics\ValueObjects\DateRange $dateRange, ?int $workspaceId, ?int $userId = null): Collection;

    public function getTopPerformers(\Src\Domain\Analytics\ValueObjects\DateRange $dateRange, ?int $workspaceId, ?int $userId = null): Collection;

    public function getRecentOffers(?int $workspaceId, int $limit = 20, ?int $userId = null): Collection;
}
