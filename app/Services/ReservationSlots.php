<?php

namespace App\Services;

use App\Models\ClosedDay;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;

/**
 * Berechnet die online reservierbaren Tage und Uhrzeiten
 * aus den Öffnungszeiten in config/gasthaus.php.
 */
class ReservationSlots
{
    /** @param array<int, array{0: string, 1: string}> $openingHours */
    public function __construct(
        private array $openingHours,
        private int $slotMinutes = 30,
        private int $lastSlotBeforeClose = 90,
        private int $leadMinutes = 60,
        private int $bookingWindowDays = 60,
        /** @var list<string> */
        private array $closedDates = [],
    ) {}

    public static function fromConfig(): self
    {
        $c = config('gasthaus.reservations');

        return new self(
            openingHours: config('gasthaus.opening_hours'),
            slotMinutes: $c['slot_minutes'],
            lastSlotBeforeClose: $c['last_slot_before_close'],
            leadMinutes: $c['lead_minutes'],
            bookingWindowDays: $c['booking_window_days'],
            closedDates: [
                ...$c['closed_dates'],
                ...ClosedDay::datesFrom(today()->toDateString()),
            ],
        );
    }

    /**
     * Alle Slots eines Tages laut Öffnungszeiten (ohne Rücksicht auf „jetzt“).
     *
     * @return list<string>
     */
    public function slotsForDay(CarbonInterface $date): array
    {
        return $this->isClosed($date) ? [] : $this->regularSlots($date);
    }

    public function isClosed(CarbonInterface $date): bool
    {
        return in_array($date->toDateString(), $this->closedDates, true);
    }

    public function isOpeningDay(CarbonInterface $date): bool
    {
        return isset($this->openingHours[$date->dayOfWeekIso]);
    }

    /**
     * Slots laut regulären Öffnungszeiten – unabhängig von Sperrtagen.
     *
     * @return list<string>
     */
    public function regularSlots(CarbonInterface $date): array
    {
        $hours = $this->openingHours[$date->dayOfWeekIso] ?? null;
        if (! $hours) {
            return [];
        }

        $open = self::toMinutes($hours[0]);
        $last = self::toMinutes($hours[1]) - $this->lastSlotBeforeClose;

        $slots = [];
        for ($m = $open; $m <= $last; $m += $this->slotMinutes) {
            $slots[] = sprintf('%02d:%02d', intdiv($m, 60), $m % 60);
        }

        return $slots;
    }

    /**
     * Für Gäste online buchbare Slots eines Tages (berücksichtigt Vorlaufzeit und Buchungsfenster).
     *
     * @return list<string>
     */
    public function bookableSlots(CarbonInterface $date, ?CarbonInterface $now = null): array
    {
        $now = CarbonImmutable::instance($now ?? now());
        // Tag immer in derselben Zeitzone wie „jetzt“ betrachten
        $day = CarbonImmutable::parse($date->toDateString(), $now->getTimezone());

        if ($day->lt($now->startOfDay()) || $day->gt($now->startOfDay()->addDays($this->bookingWindowDays))) {
            return [];
        }

        $earliest = $now->addMinutes($this->leadMinutes);

        return array_values(array_filter(
            $this->slotsForDay($day),
            fn (string $slot) => $day->setTimeFromTimeString($slot)->gte($earliest),
        ));
    }

    /**
     * Buchbare Tage mit ihren Slots, z. B. ['2026-12-10' => ['10:00', …], …].
     *
     * @return array<string, list<string>>
     */
    public function calendar(?CarbonInterface $now = null): array
    {
        $now = CarbonImmutable::instance($now ?? now());
        $result = [];

        for ($i = 0; $i <= $this->bookingWindowDays; $i++) {
            $day = $now->startOfDay()->addDays($i);
            $slots = $this->bookableSlots($day, $now);
            if ($slots) {
                $result[$day->toDateString()] = $slots;
            }
        }

        return $result;
    }

    public function isBookable(string $date, string $time, ?CarbonInterface $now = null): bool
    {
        return in_array($time, $this->bookableSlots(CarbonImmutable::parse($date), $now), true);
    }

    private static function toMinutes(string $hhmm): int
    {
        [$h, $m] = array_map('intval', explode(':', $hhmm));

        return $h * 60 + $m;
    }
}
