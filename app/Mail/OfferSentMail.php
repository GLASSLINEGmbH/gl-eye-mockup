<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Src\Domain\Offer\Entities\Offer;

class OfferSentMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(
        public Offer $offer,
        public string $subjectText,
        public string $bodyHtml,
        public string $pdfContent,
        public string $fileName
    ) {}

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->subjectText,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.offers.sent',
            with: [
                'bodyHtml' => $this->bodyHtml,
                'offer' => $this->offer,
                'trackingUrl' => route('offers.tracking.pixel', [
                    'offer' => $this->offer->id,
                    'hash' => sha1($this->offer->id.$this->offer->created_at->format('Y-m-d H:i:s')),
                    'ts' => time(),
                ]),
            ],
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [
            Attachment::fromData(
                fn () => $this->pdfContent,
                $this->fileName
            )
                ->withMime('application/pdf'),
        ];
    }
}
