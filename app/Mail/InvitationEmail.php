<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class InvitationEmail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public \Src\Domain\Users\Entities\Invitation $invitation,
        public string $acceptUrl,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Sie wurden zu Glassline eingeladen',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.invitations.invite',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
