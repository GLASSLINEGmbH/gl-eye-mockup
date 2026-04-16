<?php

declare(strict_types=1);

namespace Src\Application\Offer\CommandHandlers;

use Src\Application\Bus\CommandHandler;
use Src\Application\Offer\Commands\CreateOfferCommand;
use Src\Domain\Offer\Entities\Offer;
use Src\Domain\Offer\Enums\OfferSalesStage;
use Src\Domain\Offer\Enums\OfferStatus;
use Src\Domain\Offer\Repositories\OfferRepositoryInterface;

final readonly class CreateOfferHandler implements CommandHandler
{
    public function __construct(
        private OfferRepositoryInterface $offerRepository,
    ) {}

    public function handle(CreateOfferCommand $command): Offer
    {
        // Ensure VAT rate is set - fallback to country's VAT rate if not provided
        $vatRate = $command->vatRate;
        if ($vatRate === null || $vatRate == 0) {
            $country = \Src\Domain\Country\Entities\Country::find($command->countryId);
            $vatRate = $country?->vat_rate ?? 19.0;
        }

        $offer = new Offer([
            'offer_no' => $this->offerRepository->generateOfferNumber(),
            'workspace_id' => $command->workspaceId,
            'country_id' => $command->countryId,
            'currency_id' => $command->currencyId,
            'customer_id' => $command->customerId,
            'user_id' => $command->userId,
            'price_list_id' => $command->priceListId,
            'title' => $command->title,
            'status' => OfferStatus::Draft,
            'vat_rate' => $vatRate,
            'global_discount' => 0.0,
            'subtotal' => 0.0,
            'vat' => 0.0,
            'total' => 0.0,
            'current_step' => 1,
            'contact_partner_ids' => $command->contactPartnerIds,
        ]);

        $offer->initializeSalesStage();

        if ($command->salesStage) {
            $offer->changeSalesStage(OfferSalesStage::from($command->salesStage));
        }

        $this->offerRepository->save($offer);

        return $offer;
    }
}
