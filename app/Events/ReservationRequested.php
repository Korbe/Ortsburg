<?php

namespace App\Events;

use App\Models\Reservation;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/**
 * Ein Gast hat online eine Reservierung angefragt.
 * Der Listener schickt Thomas eine Benachrichtigung per Mail.
 */
class ReservationRequested
{
    use Dispatchable, SerializesModels;

    public function __construct(public Reservation $reservation) {}
}
