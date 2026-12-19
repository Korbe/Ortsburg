<?php

namespace App\Http\Controllers;

use App\Services\ReservationSlots;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    public function __invoke(ReservationSlots $slots): Response
    {
        $g = config('gasthaus');

        return Inertia::render('Home', [
            'gasthaus' => [
                'name' => $g['name'],
                'owner' => $g['owner'],
                'since' => $g['since'],
                'contact' => $g['contact'],
                'openingHours' => $g['opening_hours'],
                'rooms' => $g['rooms'],
            ],
            'menu' => $g['menu'],
            'specials' => $g['specials'],
            'drinks' => $g['drinks'],
            'booking' => [
                'calendar' => $slots->calendar(),
                'maxGuests' => $g['reservations']['max_guests'],
            ],
        ]);
    }
}
