<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ReservationStatus;
use App\Events\ReservationStatusChanged;
use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class ReservationController extends Controller
{
    private const VIEWS = ['offen', 'kommend', 'vergangen', 'alle'];

    public function index(Request $request): Response
    {
        $date = $request->date('datum')?->toDateString();
        $view = in_array($request->query('ansicht'), self::VIEWS, true) ? $request->query('ansicht') : 'offen';

        $query = Reservation::query();

        if ($date) {
            $query->whereDate('date', $date)->chronological();
        } else {
            match ($view) {
                'offen' => $query->where('status', ReservationStatus::Pending)->upcoming()->chronological(),
                'kommend' => $query->upcoming()->whereIn('status', [ReservationStatus::Pending, ReservationStatus::Confirmed])->chronological(),
                'vergangen' => $query->past()->chronological('desc'),
                'alle' => $query->orderByDesc('created_at'),
            };
        }

        $reservations = $query->paginate(50)->withQueryString()->through(fn (Reservation $r) => $r->toAdminArray());

        return Inertia::render('Admin/Reservations', [
            'reservations' => $reservations,
            'filters' => ['ansicht' => $date ? null : $view, 'datum' => $date],
            'stats' => fn () => $this->stats(),
            'statuses' => ReservationStatus::forFrontend(),
            'maxGuests' => config('gasthaus.reservations.max_guests'),
        ]);
    }

    /** Reservierung, die Thomas selbst einträgt (z. B. telefonisch) – direkt bestätigt. */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'time' => ['required', 'date_format:H:i'],
            'guests' => ['required', 'integer', 'min:1', 'max:500'],
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:40'],
            'email' => ['nullable', 'email', 'max:150'],
            'message' => ['nullable', 'string', 'max:1000'],
            'internal_note' => ['nullable', 'string', 'max:1000'],
            'source' => ['required', Rule::in(['phone', 'walk_in'])],
        ], [
            'date.after_or_equal' => 'Das Datum liegt in der Vergangenheit.',
            'required' => 'Pflichtfeld.',
        ]);

        $reservation = new Reservation([
            ...$data,
            'phone' => $data['phone'] ?? '',
            'email' => $data['email'] ?? '',
            'status' => ReservationStatus::Confirmed,
        ]);
        $reservation->handled_by = $request->user()->id;
        $reservation->handled_at = now();
        $reservation->save();

        return Inertia::flash('toast', "Reservierung für {$reservation->name} eingetragen.")->back();
    }

    public function updateStatus(Request $request, Reservation $reservation): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::enum(ReservationStatus::class)],
            'status_note' => ['nullable', 'string', 'max:500'],
        ]);

        $from = $reservation->status;
        $to = ReservationStatus::from($data['status']);

        if (! $from->canTransitionTo($to)) {
            throw ValidationException::withMessages([
                'status' => "Von „{$from->label()}“ kann nicht auf „{$to->label()}“ gewechselt werden.",
            ]);
        }

        $reservation->status = $to;
        $reservation->status_note = $data['status_note'] ?? null;
        $reservation->handled_by = $request->user()->id;
        $reservation->handled_at = now();
        $reservation->save();

        event($event = new ReservationStatusChanged($reservation, $from, $to));

        $toast = "{$reservation->name}: {$to->label()}";
        $toast .= match ($event->guestMail) {
            'sent' => ' · Gast per E-Mail informiert',
            'failed' => ' · ⚠ E-Mail an den Gast konnte nicht gesendet werden – bitte anrufen',
            default => $to->notifiesGuest() ? ' · keine E-Mail-Adresse, Gast bitte anrufen' : '',
        };

        return Inertia::flash('toast', $toast)->back();
    }

    public function updateNote(Request $request, Reservation $reservation): RedirectResponse
    {
        $data = $request->validate(['internal_note' => ['nullable', 'string', 'max:1000']]);
        $reservation->update($data);

        return Inertia::flash('toast', 'Notiz gespeichert.')->back();
    }

    /** @return array<string, int> */
    private function stats(): array
    {
        $active = [ReservationStatus::Pending, ReservationStatus::Confirmed];
        $today = Reservation::whereDate('date', today())->whereIn('status', $active);

        return [
            'pending' => Reservation::where('status', ReservationStatus::Pending)->upcoming()->count(),
            'todayCount' => (clone $today)->count(),
            'todayGuests' => (int) (clone $today)->sum('guests'),
            'weekGuests' => (int) Reservation::whereBetween('date', [today(), today()->addDays(6)])
                ->where('status', ReservationStatus::Confirmed)->sum('guests'),
        ];
    }
}
