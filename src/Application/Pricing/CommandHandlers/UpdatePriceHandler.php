<?php

declare(strict_types=1);

namespace Src\Application\Pricing\CommandHandlers;

use Src\Application\Pricing\Commands\UpdatePriceCommand;
use Src\Domain\Pricing\Entities\Price;
use Src\Domain\Pricing\Repositories\PriceRepositoryInterface;

final readonly class UpdatePriceHandler
{
    public function __construct(
        private PriceRepositoryInterface $priceRepository,
    ) {}

    public function handle(UpdatePriceCommand $command): Price
    {
        $price = $this->priceRepository->findById($command->priceId);

        if (! $price) {
            throw new \RuntimeException("Price not found: {$command->priceId}");
        }

        if ($command->amount !== null) {
            $price->amount = $command->amount;
        }

        if ($command->minimumPrice !== null) {
            $price->minimum_price = $command->minimumPrice;
        }

        if ($command->active !== null) {
            $price->active = $command->active;
        }

        $this->priceRepository->save($price);

        return $price;
    }
}
