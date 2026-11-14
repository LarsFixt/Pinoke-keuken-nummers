<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class OrderReadyMail extends Mailable
{
    use Queueable;

    public function __construct(public Order $order) {}

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: __('Your order :number is ready!', ['number' => $this->order->number]),
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'mail.order-ready',
            with: [
                'trackUrl' => route('track', [
                    'order' => $this->order->number,
                    'utm_source' => 'email',
                    'utm_medium' => 'notification',
                    'utm_campaign' => 'order-ready',
                ]),
            ],
        );
    }
}
