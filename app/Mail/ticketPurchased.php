<?php

use App\Models\tickets;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Attachment;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Queue\SerializesModels;
use Symfony\Component\Mailer\Envelope;

class ticketPurchased extends Mailable{

    use Queueable, SerializesModels;

    public function __construct(
        public tickets $tickets,
        public string $qrPath
    )
    {
        
    }

    public function envelope(): Envelope{
        return new Envelope(
            subject:"Your ticket for {$this->tickets->events->title}"
        );
    }

    public function content(): Content{
        return new Content(
            markdown: 'emails.ticket-purchased',
            with: ['tickets' => $this->tickets->load('events', 'user')]
        );
    }

    public function attachments(): array{
        return[
            Attachment::fromStorageDisk('public',  $this->qrPath)->as('ticket-qrcode.png')->withMime('image/png')
        ];
    }



}