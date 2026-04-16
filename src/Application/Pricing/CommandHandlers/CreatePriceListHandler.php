<?php

declare(strict_types=1);

namespace Src\Application\Pricing\CommandHandlers;

use Src\Application\Pricing\Commands\CreatePriceListCommand;
use Src\Domain\Pricing\Entities\PriceList;
use Src\Domain\Pricing\Repositories\PriceListRepositoryInterface;

final readonly class CreatePriceListHandler
{
    public function __construct(
        private PriceListRepositoryInterface $priceListRepository,
    ) {}

    public function handle(CreatePriceListCommand $command): PriceList
    {
        $priceList = new PriceList([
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
