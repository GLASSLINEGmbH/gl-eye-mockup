<?php

declare(strict_types=1);

namespace Src\Infrastructure\Offer\Repositories;

use Illuminate\Support\Collection;
use Src\Domain\Offer\Entities\OfferTemplate;
use Src\Domain\Offer\Repositories\OfferTemplateRepositoryInterface;

final class EloquentOfferTemplateRepository implements OfferTemplateRepositoryInterface
{
    public function findById(int $id): ?OfferTemplate
    {
        return OfferTemplate::with(['blocks', 'workspace'])->find($id);
    }

    public function getAll(array $filters = []): Collection
    {
        $query = OfferTemplate::query()->with(['workspace']);

        if (isset($filters['workspace_id'])) {
            $query->where('workspace_id', $filters['workspace_id']);
        }

        if (isset($filters['locale'])) {
            $query->where('locale', $filters['locale']);
        }

        if (isset($filters['active'])) {
            $query->where('active', $filters['active']);
        }

        return $query->orderBy('name')->get();
    }

    public function getActiveForLocale(string $locale): Collection
    {
        return OfferTemplate::active()
            ->forLocale($locale)
            ->with(['blocks' => function ($query) {
                $query->active()->orderBy('sort_order');
            }])
            ->orderBy('name')
            ->get();
    }

    public function save(OfferTemplate $template): void
    {
        $template->save();
    }

    public function delete(OfferTemplate $template): void
    {
        $template->delete();
    }
}
