<?php

namespace Tests\Unit;

use App\Services\ReservationSlots;
use Carbon\CarbonImmutable;
use PHPUnit\Framework\TestCase;

class ReservationSlotsTest extends TestCase
{
    private function slots(array $closed = []): ReservationSlots
    {
        return new ReservationSlots(
            openingHours: [4 => ['10:00', '24:00'], 5 => ['10:00', '24:00'], 6 => ['10:00', '24:00'], 7 => ['10:00', '24:00']],
            closedDates: $closed,
        );
    }

    public function test_open_day_has_half_hour_slots_until_90_minutes_before_close(): void
    {
        $slots = $this->slots()->slotsForDay(CarbonImmutable::parse('2026-12-10')); // Donnerstag

        $this->assertSame('10:00', $slots[0]);
        $this->assertSame('10:30', $slots[1]);
        $this->assertSame('22:30', end($slots));
        $this->assertCount(26, $slots);
    }

    public function test_closed_weekdays_have_no_slots(): void
    {
        foreach (['2026-12-07', '2026-12-08', '2026-12-09'] as $day) { // Mo–Mi
            $this->assertSame([], $this->slots()->slotsForDay(CarbonImmutable::parse($day)));
        }
    }

    public function test_closed_dates_have_no_slots(): void
    {
        $this->assertSame([], $this->slots(['2026-12-24'])->slotsForDay(CarbonImmutable::parse('2026-12-24')));
    }

    public function test_today_only_offers_slots_after_lead_time(): void
    {
        $now = CarbonImmutable::parse('2026-12-10 17:10', 'Europe/Vienna');
        $slots = $this->slots()->bookableSlots(CarbonImmutable::parse('2026-12-10'), $now);

        $this->assertSame('18:30', $slots[0]);
    }

    public function test_past_days_and_days_beyond_window_are_not_bookable(): void
    {
        $now = CarbonImmutable::parse('2026-12-10 09:00');

        $this->assertFalse($this->slots()->isBookable('2026-12-06', '12:00', $now));
        $this->assertFalse($this->slots()->isBookable('2027-03-04', '12:00', $now)); // > 60 Tage
        $this->assertTrue($this->slots()->isBookable('2026-12-11', '12:00', $now));
        $this->assertFalse($this->slots()->isBookable('2026-12-11', '12:15', $now)); // kein 30-Min-Raster
        $this->assertFalse($this->slots()->isBookable('2026-12-11', '23:00', $now)); // zu knapp vor Sperrstunde
    }

    public function test_calendar_contains_only_open_days(): void
    {
        $calendar = $this->slots()->calendar(CarbonImmutable::parse('2026-12-09 12:00')); // Mittwoch

        $days = array_keys($calendar);
        $this->assertSame('2026-12-10', $days[0]);
        foreach ($days as $day) {
            $this->assertContains(CarbonImmutable::parse($day)->dayOfWeekIso, [4, 5, 6, 7]);
        }
    }
}
