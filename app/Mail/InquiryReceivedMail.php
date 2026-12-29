<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class InquiryReceivedMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * @param  array<string, mixed>  $payload
     */
    public function __construct(
        public string $kind,
        public array $payload,
    ) {}

    public function envelope(): Envelope
    {
        $label = $this->kind === 'volunteer' ? 'voluntariado' : 'contacto';

        return new Envelope(
            subject: 'Nuevo mensaje de '.$label.' — Casa Amate 62',
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'mail.inquiry-received',
        );
    }
}
