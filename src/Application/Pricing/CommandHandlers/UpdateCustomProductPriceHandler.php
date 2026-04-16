<?php

declare(strict_types=1);

namespace Src\Application\Pricing\CommandHandlers;

use Src\Application\Pricing\Commands\UpdateCustomProductPriceCommand;
use Src\Domain\CustomProduct\Entities\CustomProduct;

final readonly class UpdateCustomProductPriceHandler
{
    public function handle(UpdateCustomProductPriceCommand $command): CustomProduct
    {
        $customProduct = CustomProduct::findOrFail($command->customProductId);

        if ($command->unitPrice !== null) {
            $customProduct->unit_price = $command->unitPrice;
        }

        if ($command->minimumPrice !== null) {
            $customProduct->minimum_price = $command->minimumPrice;
        }

        if ($command->active !== null) {
            $customProduct->active = $command->active;
        }

        $customProduct->save();

        return $customProduct;
    }
}
