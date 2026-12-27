<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class ContactConfirmation extends Mailable
{
    public function __construct(public array $data) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'We received your message - '.config('app.name'));
    }

    public function content(): Content
    {
        return new Content(text: 'mail.contact-confirmation');
    }
}
