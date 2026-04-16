<?php

declare(strict_types=1);

namespace Src\Application\Offer\QueryHandlers;

use Illuminate\Support\Collection;
use Src\Application\Offer\Queries\GetOfferTemplatesQuery;
use Src\Domain\Offer\Repositories\OfferTemplateRepositoryInterface;

final readonly class GetOfferTemplatesHandler
{
    public function __construct(
        private OfferTemplateRepositoryInterface $templateRepository,
    ) {}

    public function handle(GetOfferTemplatesQuery $query): Collection
    {
        if ($query->locale && $query->activeOnly) {
            return $this->templateRepository->getActiveForLocale($query->locale);
        }

        $filters = [];
        if ($query->locale) {
            $filters['locale'] = $query->locale;
        }
        if ($query->activeOnly) {
            $filters['active'] = true;
        }

        return $this->templateRepository->getAll($filters);
    }
}
