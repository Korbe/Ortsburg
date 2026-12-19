<?php

namespace App\Mail;

use App\Models\Reservation;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/** Benachrichtigung an Thomas: Ein Gast hat online einen Tisch angefragt. */
class NewReservationRequest extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Reservation $reservation) {}

    public function envelope(): Envelope
    {
        $r = $this->reservation;

        return new Envelope(
            subject: sprintf(
                'Neue Reservierung: %s · %s Uhr · %d %s – %s',
                $r->date->locale('de')->isoFormat('dd, D.M.'),
                $r->time,
                $r->guests,
                $r->guests === 1 ? 'Person' : 'Personen',
                $r->name,
            ),
            // „Antworten“ geht direkt an den Gast
            replyTo: [new Address($r->email, $r->name)],
        );
    }

    public function content(): Content
    {
        return new Content(view: 'mail.reservation-request', with: [
            'r' => $this->reservation,
            'dashboardUrl' => route('admin.day', $this->reservation->date->toDateString()),
        ]);
    }
}
