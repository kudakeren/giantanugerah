<?php

namespace App\Mail;

use App\Models\Inquiry;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class InquiryReceived extends Mailable
{
    public function __construct(public Inquiry $inquiry) {}

    public function envelope(): Envelope
    {
        // Strip CR/LF so visitor-supplied text can never inject mail headers.
        $company = preg_replace('/[\r\n]+/', ' ', $this->inquiry->company) ?? '';

        return new Envelope(subject: 'Permintaan penawaran baru: '.mb_substr($company, 0, 80));
    }

    public function content(): Content
    {
        return new Content(text: 'emails.inquiry');
    }
}
