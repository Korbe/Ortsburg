<?php

namespace App\Http\Controllers;

use App\Enums\ReservationStatus;
use App\Events\ReservationRequested;
use App\Http\Requests\StoreReservationRequest;
use App\Models\Reservation;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

class ReservationController extends Controller
{
    public function store(StoreReservationRequest $request): RedirectResponse
    {
        $reservation = Reservation::create([
            ...$request->safe()->only(['date', 'time', 'guests', 'name', 'email', 'phone', 'message']),
            'status' => ReservationStatus::Pending,
            'source' => 'web',
        ]);

        ReservationRequested::dispatch($reservation);

        return Inertia::flash('reservation', [
            'name' => $reservation->name,
            'date' => $reservation->date->toDateString(),
            'time' => $reservation->time,
            'guests' => $reservation->guests,
        ])->back();
    }
}
