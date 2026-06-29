<?php

namespace App\Mail;

use App\Models\Pedido;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PedidoConfirmado extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Pedido $pedido)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Joselyn Lesan · Pedido '.$this->pedido->numero,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.pedido_confirmado',
            with: ['pedido' => $this->pedido],
        );
    }
}
