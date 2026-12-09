<?php

namespace App\Mail;

use App\Models\RfqInquiry;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class RfqStatusUpdatedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public RfqInquiry $rfq) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "[{$this->rfq->reference_code}] Pembaruan Status Permintaan Penawaran",
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.rfq-status-updated',
            with: ['rfq' => $this->rfq],
        );
    }
}
