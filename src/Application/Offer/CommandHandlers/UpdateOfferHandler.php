<?php

declare(strict_types=1);

namespace Src\Application\Offer\CommandHandlers;

use Src\Application\Bus\CommandHandler;
use Src\Application\Offer\Commands\UpdateOfferCommand;
use Src\Domain\Offer\Entities\Offer;
use Src\Domain\Offer\Enums\OfferSalesStage;
use Src\Domain\Offer\Repositories\OfferRepositoryInterface;

final readonly class UpdateOfferHandler implements CommandHandler
{
    public function __construct(
        private OfferRepositoryInterface $offerRepository,
    ) {}

    public function handle(UpdateOfferCommand $command): Offer
    {
        $offer = $this->offerRepository->findById($command->offerId);
        if (! $offer) {
            throw new \DomainException('Offer not found');
        }

        if ($command->customerId !== null) {
            $offer->customer_id = $command->customerId;
        }

        if ($command->countryId !== null) {
            $offer->country_id = $command->countryId;
        }

        if ($command->currencyId !== null) {
            $offer->currency_id = $command->currencyId;
        }

        if ($command->priceListId !== null) {
            $offer->price_list_id = $command->priceListId;
        }

        if ($command->systemId !== null) {
            $offer->system_id = $command->systemId;
        }

        if ($command->title !== null) {
            $offer->title = $command->title;
        }

        if ($command->salesStage !== null) {
            $offer->changeSalesStage(OfferSalesStage::from($command->salesStage));
        }

        if ($command->vatRate !== null) {
            $offer->vat_rate = $command->vatRate;
        }

        if ($command->globalDiscount !== null) {
            $offer->applyGlobalDiscount($command->globalDiscount);
        }

        if ($command->notes !== null) {
            $offer->notes = $command->notes;
        }

        if ($command->validUntil !== null) {
            $offer->valid_until = $command->validUntil;
        }

        if ($command->contactPartnerIds !== null) {
            $offer->contact_partner_ids = $command->contactPartnerIds;
        }

        if ($command->paymentTermTypeId !== null) {
            $offer->payment_term_type_id = $command->paymentTermTypeId;
        }

        if ($command->deliveryTermTypeId !== null) {
            $offer->delivery_term_type_id = $command->deliveryTermTypeId;
        }

        if ($command->shippingMethodTypeId !== null) {
            $offer->shipping_method_type_id = $command->shippingMethodTypeId;
        }

        if ($command->packagingCost !== null) {
            $offer->packaging_cost = $command->packagingCost;
        }

        if ($command->deliveryCost !== null) {
            $offer->delivery_cost = $command->deliveryCost;
        }

        if ($command->currentStep !== null) {
            $offer->moveToStep($command->currentStep);
        }

        // Unconfirm offer if anything other than the current step has changed.
        // This ensures the user must re-verify the PDF preview after content modifications.
        $dirtyFields = $offer->getDirty();
        unset($dirtyFields['current_step']);

        if (! empty($dirtyFields)) {
            $offer->pdf_preview_confirmed_at = null;
            $offer->confirmed_by = null;
        }

        $this->offerRepository->save($offer);

        return $offer;
    }
}
