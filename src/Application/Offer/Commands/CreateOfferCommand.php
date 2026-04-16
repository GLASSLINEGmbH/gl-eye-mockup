<?php

declare(strict_types=1);

namespace Src\Application\Offer\Commands;

use Src\Application\Bus\Command;

final readonly class CreateOfferCommand extends Command
{
    public function __construct(
        public int $workspaceId,
        public int $userId,
        public ?int $countryId = null,
        public ?int $currencyId = null,
        public ?int $customerId = null,
        public ?int $priceListId = null,
        public ?string $title = null,
        public ?string $salesStage = null,
        public float $vatRate = 0.0,
        public ?array $contactPartnerIds = null,
    ) {}
}
