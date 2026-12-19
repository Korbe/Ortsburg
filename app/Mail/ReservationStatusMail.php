<?php

namespace App\Mail;

use App\Enums\ReservationStatus;
use App\Models\Reservation;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use InvalidArgumentException;

/** Info an den Gast: Reservierung bestätigt, abgelehnt oder storniert. */
class ReservationStatusMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Reservation $reservation)
    {
        if (! $reservation->status->notifiesGuest()) {
            throw new InvalidArgumentException("Für den Status {$reservation->status->value} gibt es keine Gäste-Mail.");
        }
    }

    public function envelope(): Envelope
    {
        $name = config('gasthaus.name');

        return new Envelope(
            subject: match ($this->reservation->status) {
                ReservationStatus::Confirmed => "Ihre Reservierung ist bestätigt – {$name}",
                ReservationStatus::Declined => "Ihre Reservierungsanfrage – {$name}",
                ReservationStatus::Cancelled => "Ihre Reservierung wurde storniert – {$name}",
            },
            // Antworten des Gastes landen bei Thomas
            replyTo: [new Address(config('gasthaus.contact.email'), $name)],
        );
    }

    public function content(): Content
    {
        return new Content(view: 'mail.reservation-status', with: [
            'r' => $this->reservation,
            'status' => $this->reservation->status->value,
        ]);
    }
}
