<?php

declare(strict_types=1);

namespace Src\Infrastructure\Offer\Repositories;

use Illuminate\Support\Collection;
use Src\Domain\Offer\Entities\Offer;
use Src\Domain\Offer\Enums\OfferSalesStage;
use Src\Domain\Offer\Repositories\OfferRepositoryInterface;

final class EloquentOfferRepository implements OfferRepositoryInterface
{
    public function findById(int $id): ?Offer
    {
        return Offer::with([
            'workspace',
            'country',
            'currency',
            'customer',
            'user',
            'priceList',
            'template',
            'items.product',
            'items.productVariant',
            'items.customProduct.uom',
            'paymentTermType',
            'deliveryTermType',
            'shippingMethodType',
        ])->find($id);
    }

    public function findByOfferNo(string $offerNo): ?Offer
    {
        return Offer::where('offer_no', $offerNo)
            ->with([
                'workspace',
                'country',
                'currency',
                'customer',
                'user',
                'priceList',
                'items',
            ])
            ->first();
    }

    public function getAll(array $filters = []): Collection
    {
        $query = Offer::query()->with([
            'workspace',
            'customer',
            'user',
            'currency',
            'country',
        ]);

        if (isset($filters['workspace_id'])) {
            $query->where('workspace_id', $filters['workspace_id']);
        }

        if (isset($filters['customer_id'])) {
            $query->where('customer_id', $filters['customer_id']);
        }

        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (isset($filters['user_id'])) {
            $query->where('user_id', $filters['user_id']);
        }

        if (isset($filters['number'])) {
            $query->where('offer_no', 'like', "%{$filters['number']}%");
        }

        return $query->orderBy('created_at', 'desc')->get();
    }

    public function getAllPaginated(array $filters = [], int $perPage = 25): \Illuminate\Contracts\Pagination\LengthAwarePaginator
    {
        $query = Offer::query()->with([
            'customer',
            'currency',
            'confirmedByUser',
        ]);

        if (isset($filters['workspace_id'])) { $query->where('workspace_id', $filters['workspace_id']); }
        if (isset($filters['customer_id']))  { $query->where('customer_id',  $filters['customer_id']); }
        if (isset($filters['status']))       { $query->where('status',        $filters['status']); }
        if (isset($filters['user_id']))      { $query->where('user_id',       $filters['user_id']); }
        if (isset($filters['sales_stage']))  { $query->where('sales_stage',   $filters['sales_stage']); }
        if (isset($filters['number']))       { $query->where('offer_no', 'like', "%{$filters['number']}%"); }

        match ($filters['sort'] ?? 'newest') {
            'oldest'     => $query->orderBy('created_at', 'asc'),
            'total_asc'  => $query->orderBy('total', 'asc'),
            'total_desc' => $query->orderBy('total', 'desc'),
            default      => $query->orderBy('created_at', 'desc'),
        };

        return $query->paginate($perPage);
    }

    public function save(Offer $offer): void
    {
        $offer->save();
    }

    public function delete(Offer $offer): void
    {
        $offer->delete();
    }

    public function generateOfferNumber(): string
    {
        $year = date('Y');
        $prefix = "OFF-{$year}-";

        $lastOffer = Offer::where('offer_no', 'like', "{$prefix}%")
            ->orderBy('offer_no', 'desc')
            ->first();

        if ($lastOffer) {
            $lastNumber = (int) str_replace($prefix, '', $lastOffer->offer_no);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        return $prefix.str_pad((string) $newNumber, 5, '0', STR_PAD_LEFT);
    }

    // Analytics methods

    public function getAnalyticsSummary(\Src\Domain\Analytics\ValueObjects\DateRange $dateRange, ?int $workspaceId, ?int $userId = null): array
    {
        $query = Offer::query()
            ->when($workspaceId, fn ($q) => $q->where('workspace_id', $workspaceId))
            ->when($userId, fn ($q) => $q->where('user_id', $userId))
            ->whereBetween('created_at', [$dateRange->start, $dateRange->end]);

        $result = $query->selectRaw('
            COUNT(*) as total_offers,
            COUNT(CASE WHEN status = "sent" THEN 1 END) as sent_offers,
            COUNT(viewed_at) as viewed_offers,
            COUNT(CASE WHEN sales_stage = "written_order_received" THEN 1 END) as accepted_offers,
            0 as rejected_offers,
            SUM(CASE WHEN sales_stage = "written_order_received" THEN total ELSE 0 END) as total_revenue,
            AVG(total) as avg_value
        ')->first();

        return [
            'total_offers' => $result->total_offers ?? 0,
            'sent_offers' => $result->sent_offers ?? 0,
            'viewed_offers' => $result->viewed_offers ?? 0,
            'accepted_offers' => $result->accepted_offers ?? 0,
            'rejected_offers' => $result->rejected_offers ?? 0,
            'total_revenue' => $result->total_revenue ?? 0,
            'avg_value' => $result->avg_value ?? 0,
        ];
    }

    public function getOffersTrend(\Src\Domain\Analytics\ValueObjects\DateRange $dateRange, ?int $workspaceId, ?int $userId = null): Collection
    {
        return Offer::query()
            ->when($workspaceId, fn ($q) => $q->where('workspace_id', $workspaceId))
            ->when($userId, fn ($q) => $q->where('user_id', $userId))
            ->whereBetween('created_at', [$dateRange->start, $dateRange->end])
            ->selectRaw('DATE(created_at) as date, status, sales_stage, COUNT(*) as count, SUM(total) as total_value')
            ->groupBy('date', 'status', 'sales_stage')
            ->orderBy('date')
            ->get();
    }

    public function getStatusDistribution(\Src\Domain\Analytics\ValueObjects\DateRange $dateRange, ?int $workspaceId, ?int $userId = null): Collection
    {
        return Offer::query()
            ->when($workspaceId, fn ($q) => $q->where('workspace_id', $workspaceId))
            ->when($userId, fn ($q) => $q->where('user_id', $userId))
            ->whereBetween('created_at', [$dateRange->start, $dateRange->end])
            ->whereNotNull('sales_stage')
            ->selectRaw('sales_stage, COUNT(*) as count, SUM(total) as total_value')
            ->groupBy('sales_stage')
            ->get()
            ->sortBy(fn ($item) => ($item->sales_stage instanceof OfferSalesStage ? $item->sales_stage : OfferSalesStage::from($item->sales_stage))->sortOrder())
            ->values();
    }

    public function getTopPerformers(\Src\Domain\Analytics\ValueObjects\DateRange $dateRange, ?int $workspaceId, ?int $userId = null): Collection
    {
        return Offer::query()
            ->when($workspaceId, fn ($q) => $q->where('offers.workspace_id', $workspaceId))
            ->when($userId, fn ($q) => $q->where('offers.user_id', $userId))
            ->whereBetween('offers.created_at', [$dateRange->start, $dateRange->end])
            ->join('users', 'offers.user_id', '=', 'users.id')
            ->selectRaw('
                users.id as user_id,
                users.name as user_name,
                COUNT(*) as offer_count,
                COUNT(CASE WHEN offers.sales_stage = "written_order_received" THEN 1 END) as accepted_count,
                SUM(CASE WHEN offers.sales_stage = "written_order_received" THEN offers.total ELSE 0 END) as total_revenue
            ')
            ->groupBy('users.id', 'users.name')
            ->orderByDesc('offer_count')
            ->limit(10)
            ->get();
    }

    public function getRecentOffers(?int $workspaceId, int $limit = 20, ?int $userId = null): Collection
    {
        return Offer::query()
            ->when($workspaceId, fn ($q) => $q->where('workspace_id', $workspaceId))
            ->when($userId, fn ($q) => $q->where('user_id', $userId))
            ->with(['customer'])
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }
}
