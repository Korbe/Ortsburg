<?php

namespace App\Events;

use App\Enums\ReservationStatus;
use App\Models\Reservation;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/**
 * Thomas hat eine Reservierung bestätigt, abgelehnt, storniert oder wieder geöffnet.
 * Der Listener informiert den Gast per Mail und hält das Ergebnis in $guestMail fest.
 */
class ReservationStatusChanged
{
    use Dispatchable, SerializesModels;

    /** null = keine Mail nötig/möglich, 'sent' oder 'failed' */
    public ?string $guestMail = null;

    public function __construct(
        public Reservation $reservation,
        public ReservationStatus $from,
        public ReservationStatus $to,
    ) {}
}
