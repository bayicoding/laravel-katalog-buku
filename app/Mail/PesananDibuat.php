<?php

namespace App\Mail;

use App\Models\Pesanan;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PesananDibuat extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public Pesanan $pesanan) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Pesanan {$this->pesanan->nomor} sudah kami terima",
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'email.pesanan-dibuat',
        );
    }

    public function attachments(): array
    {
        return [
            Attachment::fromData(fn () => $this->pesanan->invoice()->output(), "invoice-{$this->pesanan->nomor}.pdf")
                ->withMime('application/pdf'),
        ];
    }
}
