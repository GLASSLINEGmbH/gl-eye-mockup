<?php

declare(strict_types=1);

namespace Src\Application\CustomProduct\CommandHandlers;

use Src\Application\Bus\CommandHandler;
use Src\Application\CustomProduct\Commands\DeleteCustomProductCommand;
use Src\Domain\CustomProduct\Repositories\CustomProductRepositoryInterface;

final readonly class DeleteCustomProductHandler implements CommandHandler
{
    public function __construct(
        private CustomProductRepositoryInterface $customProductRepository
    ) {}

    public function handle(DeleteCustomProductCommand $command): void
    {
        $customProduct = $this->customProductRepository->findById($command->id);

        if (! $customProduct) {
            throw new \DomainException('Custom product not found');
        }

        // Soft delete by deactivating
        $customProduct->deactivate();
    }
}
