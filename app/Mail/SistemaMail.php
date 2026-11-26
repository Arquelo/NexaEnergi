<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Attachment;

class SistemaMail extends Mailable
{
    public $cliente;
    public $pdf;
    public $cotizacion;

    public function __construct($cliente, $pdf, $cotizacion)
    {
        $this->cliente = $cliente;
        $this->pdf = $pdf;
        $this->cotizacion = $cotizacion;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Cotización AllElectric | ' . $this->cliente->nombre,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'cotizacion.emails.cotizacion',
        );
    }

    public function attachments(): array
    {
        return [
            Attachment::fromPath($this->pdf)
                ->as('Cotizacion.pdf')
                ->withMime('application/pdf'),
        ];
    }
}
