<?php

declare(strict_types=1);

namespace Src\Application\Pricing\CommandHandlers;

use Src\Application\Pricing\Commands\DeletePriceListCommand;
use Src\Domain\Pricing\Repositories\PriceListRepositoryInterface;

final readonly class DeletePriceListHandler
{
    public function __construct(
        private PriceListRepositoryInterface $priceListRepository,
    ) {}

    public function handle(DeletePriceListCommand $command): void
    {
        $priceList = $this->priceListRepository->findById($command->priceListId);

        if (! $priceList) {
            throw new \RuntimeException("Price list not found: {$command->priceListId}");
        }

        $this->priceListRepository->delete($priceList);
    }
}
