<?php

namespace App\Mail;

use App\Models\Prestamo;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class PrestamoVencidoMail extends Mailable
{
    public function __construct(public Prestamo $prestamo) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: "PrestaLab: préstamo vencido {$this->prestamo->folio}");
    }

    public function content(): Content
    {
        return new Content(view: 'emails.prestamo-vencido');
    }
}