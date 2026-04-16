<?php

declare(strict_types=1);

namespace Src\Domain\Offer\Repositories;

use Illuminate\Support\Collection;
use Src\Domain\Offer\Entities\OfferTemplate;

interface OfferTemplateRepositoryInterface
{
    public function findById(int $id): ?OfferTemplate;

    public function getAll(array $filters = []): Collection;

    public function getActiveForLocale(string $locale): Collection;

    public function save(OfferTemplate $template): void;

    public function delete(OfferTemplate $template): void;
}
