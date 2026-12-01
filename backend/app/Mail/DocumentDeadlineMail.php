<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class DocumentDeadlineMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $recipientName,
        public string $documentCode,
        public string $messageText,
        public string $documentUrl,
        public string $deadline,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: "ODF deadline notice: {$this->documentCode}");
    }

    public function content(): Content
    {
        return new Content(view: 'emails.document-deadline');
    }
}
