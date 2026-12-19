<?php

namespace App\Listeners;

use App\Events\ReservationRequested;
use App\Mail\NewReservationRequest;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

/** Neue Online-Anfrage → Mail an Thomas. */
class SendNewReservationNotification
{
    public function handle(ReservationRequested $event): void
    {
        $to = config('gasthaus.reservations.notify_email');

        if (! $to) {
            return;
        }

        try {
            Mail::to($to)->send(new NewReservationRequest($event->reservation));
        } catch (Throwable $e) {
            // Die Reservierung ist gespeichert und im Dashboard sichtbar –
            // ein Mailserver-Problem darf die Anfrage des Gastes nicht scheitern lassen.
            Log::error('Reservierungs-Mail an Betreiber fehlgeschlagen', [
                'reservation' => $event->reservation->id,
                'error' => $e->getMessage(),
            ]);
        }
    }
}
