<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OrderPlaced extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Order $order,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "New Order #{$this->order->order_number}",
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'mail.order-placed',
            with: [
                'orderNumber' => $this->order->order_number,
                'customerName' => $this->order->customer_name,
                'customerPhone' => $this->order->customer_phone,
                'tableName' => $this->order->table?->name,
                'total' => $this->order->total,
                'items' => $this->order->items,
                'notes' => $this->order->notes,
            ],
        );
    }
}
