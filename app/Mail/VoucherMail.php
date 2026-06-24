<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\Venta;

class VoucherMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Venta $venta)
    {
        //
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Tu comprobante de compra - Trux-up',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.voucher',
            with: [
                'venta' => $this->venta,
            ],
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
