<?php

declare(strict_types=1);

namespace Src\Domain\Shared\ValueObjects;

/**
 * Domain value object for pagination results.
 * This is infrastructure-agnostic and can hold any type of items.
 *
 * @template T
 */
final class PaginationResult
{
    /**
     * @param  array<T>  $items  The paginated items
     * @param  int  $total  Total number of items
     * @param  int  $page  Current page number (1-based)
     * @param  int  $perPage  Number of items per page
     * @param  int  $totalPages  Total number of pages
     */
    public function __construct(
        private readonly array $items,
        private readonly int $total,
        private readonly int $page,
        private readonly int $perPage,
        private readonly int $totalPages,
    ) {}

    /**
     * @return array<T>
     */
    public function items(): array
    {
        return $this->items;
    }

    public function total(): int
    {
        return $this->total;
    }

    public function page(): int
    {
        return $this->page;
    }

    public function perPage(): int
    {
        return $this->perPage;
    }

    public function totalPages(): int
    {
        return $this->totalPages;
    }

    public function hasMorePages(): bool
    {
        return $this->page < $this->totalPages;
    }

    public function hasPreviousPage(): bool
    {
        return $this->page > 1;
    }
}
