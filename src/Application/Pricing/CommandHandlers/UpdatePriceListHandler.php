<?php

declare(strict_types=1);

namespace Src\Application\Pricing\CommandHandlers;

use Src\Application\Pricing\Commands\UpdatePriceListCommand;
use Src\Domain\Pricing\Entities\PriceList;
use Src\Domain\Pricing\Repositories\PriceListRepositoryInterface;

final readonly class UpdatePriceListHandler
{
    public function __construct(
        private PriceListRepositoryInterface $priceListRepository,
    ) {}

    public function handle(UpdatePriceListCommand $command): PriceList
    {
        $priceList = $this->priceListRepository->findById($command->priceListId);

        if (! $priceList) {
            throw new \RuntimeException("Price list not found: {$command->priceListId}");
        }

        $priceList->fill([
            'workspace_id' => $command->workspace_id,
            'name' => $command->name,
            'currency' => $command->currency,
            'is_default' => $command->is_default,
            'active' => $command->active,
        ]);

        $this->priceListRepository->save($priceList);

        return $priceList;
    }
}
