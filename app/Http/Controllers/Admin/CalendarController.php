<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ReservationStatus;
use App\Http\Controllers\Controller;
use App\Models\ClosedDay;
use App\Models\Reservation;
use App\Services\ReservationSlots;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CalendarController extends Controller
{
    /** Monatsübersicht: Gäste, Reservierungen und offene Anfragen pro Tag. */
    public function month(Request $request, ReservationSlots $slots): Response
    {
        $month = rescue(
            fn () => CarbonImmutable::createFromFormat('!Y-m', (string) $request->query('monat')),
            null,
            false,
        ) ?: CarbonImmutable::today()->startOfMonth();

        $from = $month->startOfMonth()->startOfWeek(CarbonImmutable::MONDAY);
        $to = $month->endOfMonth()->endOfWeek(CarbonImmutable::SUNDAY);

        $stats = Reservation::query()
            ->whereBetween('date', [$from->toDateString(), $to->toDateString().' 23:59:59'])
            ->selectRaw('date(date) as day')
            ->selectRaw('sum(case when status in (?, ?) then guests else 0 end) as guests', [ReservationStatus::Pending->value, ReservationStatus::Confirmed->value])
            ->selectRaw('sum(case when status in (?, ?) then 1 else 0 end) as tables', [ReservationStatus::Pending->value, ReservationStatus::Confirmed->value])
            ->selectRaw('sum(case when status = ? then 1 else 0 end) as pending', [ReservationStatus::Pending->value])
            ->groupBy('day')
            ->get()
            ->keyBy('day');

        $closed = ClosedDay::whereBetween('date', [$from->toDateString(), $to->toDateString()])->pluck('reason', 'date');

        $days = [];
        for ($d = $from; $d->lte($to); $d = $d->addDay()) {
            $key = $d->toDateString();
            $s = $stats->get($key);
            $days[] = [
                'date' => $key,
                'inMonth' => $d->month === $month->month,
                'isOpeningDay' => $slots->isOpeningDay($d),
                'closed' => $closed->has($key),
                'closedReason' => $closed->get($key),
                'guests' => (int) ($s->guests ?? 0),
                'tables' => (int) ($s->tables ?? 0),
                'pending' => (int) ($s->pending ?? 0),
            ];
        }

        return Inertia::render('Admin/Calendar', [
            'month' => $month->format('Y-m'),
            'days' => $days,
            'maxGuestsInMonth' => max(1, ...array_column($days, 'guests')),
        ]);
    }

    /** Tagesansicht nach Halbstunden-Fenstern. */
    public function day(string $date, ReservationSlots $slots): Response
    {
        $day = rescue(fn () => CarbonImmutable::createFromFormat('!Y-m-d', $date), null, false);
        abort_unless($day, 404);

        $reservations = Reservation::whereDate('date', $day->toDateString())->chronological()->get();

        // Raster aus Öffnungszeiten + evtl. abweichende Uhrzeiten aus manuellen Einträgen
        $times = collect($slots->regularSlots($day))
            ->merge($reservations->pluck('time'))
            ->unique()->sort()->values();

        $timeline = $times->map(function (string $time) use ($reservations) {
            $items = $reservations->where('time', $time)->values();

            return [
                'time' => $time,
                'guests' => $items->filter(fn ($r) => $r->status->occupiesTable())->sum('guests'),
                'reservations' => $items->map->toAdminArray(),
            ];
        });

        $active = $reservations->filter(fn ($r) => $r->status->occupiesTable());
        $closed = ClosedDay::firstWhere('date', $day->toDateString());

        return Inertia::render('Admin/Day', [
            'date' => $day->toDateString(),
            'prev' => $day->subDay()->toDateString(),
            'next' => $day->addDay()->toDateString(),
            'isOpeningDay' => $slots->isOpeningDay($day),
            'isPast' => $day->lt(CarbonImmutable::today()),
            'closed' => $closed ? ['reason' => $closed->reason] : null,
            'timeline' => $timeline,
            'totals' => [
                'guests' => $active->sum('guests'),
                'tables' => $active->count(),
                'pending' => $reservations->where('status', ReservationStatus::Pending)->count(),
                'confirmedGuests' => $reservations->where('status', ReservationStatus::Confirmed)->sum('guests'),
            ],
            'statuses' => ReservationStatus::forFrontend(),
        ]);
    }
}
