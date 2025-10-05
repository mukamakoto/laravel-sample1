<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class QuoteRequestMail extends Mailable
{
    use Queueable, SerializesModels;

    public $customerInfo;
    public $quoteData;
    public $submittedAt;

    /**
     * Create a new message instance.
     */
    public function __construct($customerInfo, $quoteData, $submittedAt)
    {
        $this->customerInfo = $customerInfo;
        $this->quoteData = $quoteData;
        $this->submittedAt = $submittedAt;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '見積依頼が届きました - ' . $this->customerInfo['name'],
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.quote-request',
            with: [
                'customer_info' => $this->customerInfo,
                'quote_data' => $this->quoteData,
                'submitted_at' => $this->submittedAt,
            ]
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
