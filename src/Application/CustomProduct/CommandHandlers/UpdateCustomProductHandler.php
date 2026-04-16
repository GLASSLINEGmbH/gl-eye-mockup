<?php

declare(strict_types=1);

namespace Src\Application\CustomProduct\CommandHandlers;

use Src\Application\Bus\CommandHandler;
use Src\Application\CustomProduct\Commands\UpdateCustomProductCommand;
use Src\Domain\CustomProduct\Entities\CustomProduct;
use Src\Domain\CustomProduct\Repositories\CustomProductRepositoryInterface;

final readonly class UpdateCustomProductHandler implements CommandHandler
{
    public function __construct(
        private CustomProductRepositoryInterface $customProductRepository
    ) {}

    public function handle(UpdateCustomProductCommand $command): CustomProduct
    {
        $customProduct = $this->customProductRepository->findById($command->id);

        if (! $customProduct) {
            throw new \DomainException('Custom product not found');
        }

        $customProduct->fill([
            'name' => $command->name,
            'sku' => $command->sku,
            'description' => $command->description,
            'image_path' => $command->imagePath,
            'unit_price' => $command->unitPrice,
            'uom_id' => $command->uomId,
        ]);

        $this->customProductRepository->save($customProduct);

        return $customProduct;
    }
}
