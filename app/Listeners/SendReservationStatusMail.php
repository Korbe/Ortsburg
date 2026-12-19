<?php

namespace App\Listeners;

use App\Events\ReservationStatusChanged;
use App\Mail\ReservationStatusMail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

/** Bestätigt / abgelehnt / storniert → Mail an den Gast (falls E-Mail-Adresse vorhanden). */
class SendReservationStatusMail
{
    public function handle(ReservationStatusChanged $event): void
    {
        $reservation = $event->reservation;

        if (! $event->to->notifiesGuest() || ! filter_var($reservation->email, FILTER_VALIDATE_EMAIL)) {
            return;
        }

        try {
            Mail::to($reservation->email, $reservation->name)->send(new ReservationStatusMail($reservation));
            $event->guestMail = 'sent';
        } catch (Throwable $e) {
            Log::error('Reservierungs-Mail an Gast fehlgeschlagen', [
                'reservation' => $reservation->id,
                'status' => $event->to->value,
                'error' => $e->getMessage(),
            ]);

            $event->guestMail = 'failed'; // Thomas bekommt im Dashboard einen Hinweis
        }
    }
}
