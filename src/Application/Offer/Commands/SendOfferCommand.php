<?php

declare(strict_types=1);

namespace Src\Application\Offer\Commands;

use App\Mail\OfferSentMail;
use Illuminate\Support\Facades\Mail;
use Src\Domain\Offer\Entities\Offer;
use Src\Domain\Offer\Enums\OfferStatus;
use Src\Domain\Shared\Entities\OutboxEmail;

class SendOfferCommand
{
    public function __construct(
        private GenerateOfferPdfCommand $pdfCommand
    ) {}

    public function execute(
        int $offerId,
        string $toEmail,
        string $subject,
        string $body,
        array $cc = [],
        array $bcc = [],
        ?int $userId = null
    ): Offer {
        $offer = Offer::findOrFail($offerId);

        // 1. Generate PDF (Content only, without saving file to disk if possible,
        // using base64 or stream from PdfService if available.
        // Our PdfService wraps Browsershot which usually saves to disk or returns binary.
        // Let's assume GenerateOfferPdfCommand returns the PdfBuilder, and we can get string.

        $pdfBuilder = $this->pdfCommand->execute($offer);
        $pdfContent = $pdfBuilder->base64(); // Spatie/LaravelPdf offers base64() or pdf()
        // Wait, base64() returns base64 string. We need binary for attachment generally
        // or we can decode it. attachment expects data.
        $pdfBinary = base64_decode($pdfContent);

        $fileName = 'offer-'.$offer->offer_no.'.pdf';

        // 2. Send Email
        $mail = new OfferSentMail($offer, $subject, $body, $pdfBinary, $fileName);

        // Apply CC/BCC
        $pendingMail = Mail::to($toEmail);
        if (! empty($cc)) {
            $pendingMail->cc($cc);
        }
        if (! empty($bcc)) {
            $pendingMail->bcc($bcc);
        }

        $pendingMail->send($mail);

        // 3. Log to Outbox
        OutboxEmail::create([
            'to_email' => $toEmail,
            'subject' => $subject,
            'body_html' => $body,
            'status' => 'sent', // Assumed sent if no exception
            'related_type' => Offer::class,
            'related_id' => $offer->id,
            'user_id' => $offer->user_id,
            'workspace_id' => $offer->workspace_id,
            'sent_at' => now(),
            'attachments_json' => ['pdf' => $fileName],
        ]);

        // 4. Update Status
        if ($offer->status === OfferStatus::Draft) {
            $offer->status = OfferStatus::Sent;
            $offer->advanceSalesStageOnSend();
            $offer->save();
        }

        return $offer;
    }
}
