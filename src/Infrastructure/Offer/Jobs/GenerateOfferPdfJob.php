<?php

declare(strict_types=1);

namespace Src\Infrastructure\Offer\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Src\Domain\Offer\Entities\Offer;

/**
 * Job to generate PDF for an offer.
 * This is a placeholder for future PDF generation implementation.
 */
class GenerateOfferPdfJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        private readonly int $offerId
    ) {}

    public function handle(): void
    {
        $offer = Offer::with(['items', 'customer', 'workspace'])->findOrFail($this->offerId);

        // TODO: Implement PDF generation logic
        // This will be implemented in a future iteration
        // For now, this is a placeholder

        \Log::info("PDF generation requested for offer: {$offer->offer_no}");
    }
}
