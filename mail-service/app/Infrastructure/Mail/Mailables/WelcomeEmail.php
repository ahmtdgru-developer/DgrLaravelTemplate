<?php

namespace App\Infrastructure\Mail\Mailables;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

final class WelcomeEmail extends Mailable
{
    use Queueable;

    public function __construct(
        private readonly string $recipientName,
        private readonly string $verificationUrl,
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Welcome to the authentication platform');
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.welcome',
            with: [
                'recipientName' => $this->recipientName,
                'verificationUrl' => $this->verificationUrl,
            ],
        );
    }
}
