<?php

namespace Tests\Feature;

use App\Enums\ReservationStatus;
use App\Events\ReservationRequested;
use App\Events\ReservationStatusChanged;
use App\Models\ClosedDay;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ReservationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // Mittwoch, 9.12.2026, 12:00 Uhr Wiener Zeit
        $this->travelTo(now()->setTimezone('Europe/Vienna')->setDate(2026, 12, 9)->setTime(12, 0));
    }

    private function validPayload(array $overrides = []): array
    {
        return [
            'date' => '2026-12-11',
            'time' => '18:30',
            'guests' => 4,
            'name' => 'Maria Huber',
            'email' => 'Maria@Example.com',
            'phone' => '0664 1234567',
            'message' => 'Mit Kinderstuhl',
            'privacy' => true,
            'website' => '',
            ...$overrides,
        ];
    }

    public function test_home_page_offers_booking_calendar(): void
    {
        $this->get('/')->assertOk()->assertInertia(fn (Assert $page) => $page
            ->component('Home')
            ->where('booking.calendar.2026-12-10.0', '10:00')
            ->missing('booking.calendar.2026-12-09'));
    }

    public function test_guest_can_request_a_reservation(): void
    {
        Event::fake([ReservationRequested::class]);

        $this->from('/')->post('/reservierung', $this->validPayload())
            ->assertRedirect('/')
            ->assertSessionHasNoErrors();

        $r = Reservation::sole();
        $this->assertSame(ReservationStatus::Pending, $r->status);
        $this->assertSame('maria@example.com', $r->email);
        $this->assertSame('18:30', $r->time);
        Event::assertDispatched(ReservationRequested::class);
    }

    public function test_closed_day_is_rejected(): void
    {
        $this->post('/reservierung', $this->validPayload(['date' => '2026-12-14']))->assertSessionHasErrors('time');
        $this->assertDatabaseCount('reservations', 0);
    }

    public function test_off_grid_time_is_rejected(): void
    {
        $this->post('/reservierung', $this->validPayload(['time' => '18:45']))->assertSessionHasErrors('time');
    }

    public function test_required_fields_and_limits(): void
    {
        $this->post('/reservierung', $this->validPayload([
            'name' => '', 'email' => 'kein-mail', 'phone' => 'abc', 'guests' => 99, 'privacy' => false,
        ]))->assertSessionHasErrors(['name', 'email', 'phone', 'guests', 'privacy']);
    }

    public function test_honeypot_blocks_bots(): void
    {
        $this->post('/reservierung', $this->validPayload(['website' => 'http://spam']))->assertSessionHasErrors('website');
        $this->assertDatabaseCount('reservations', 0);
    }

    public function test_dashboard_requires_login(): void
    {
        $this->get('/admin/reservierungen')->assertRedirect('/login');
    }

    public function test_login_and_dashboard(): void
    {
        $user = User::factory()->create(['password' => 'geheim-passwort']);
        Reservation::factory()->on('2026-12-10', '12:00')->create();

        $this->post('/login', ['email' => $user->email, 'password' => 'falsch'])->assertSessionHasErrors('email');
        $this->post('/login', ['email' => $user->email, 'password' => 'geheim-passwort'])->assertRedirect('/admin/kalender');

        $this->get('/admin/reservierungen')->assertOk()->assertInertia(fn (Assert $page) => $page
            ->component('Admin/Reservations')
            ->has('reservations.data', 1)
            ->where('stats.pending', 1));
    }

    public function test_owner_can_confirm_and_decline(): void
    {
        Event::fake([ReservationStatusChanged::class]);
        $user = User::factory()->create();
        $a = Reservation::factory()->create();
        $b = Reservation::factory()->create();

        $this->actingAs($user)->patch("/admin/reservierungen/{$a->id}/status", ['status' => 'confirmed'])->assertSessionHasNoErrors();
        $this->actingAs($user)->patch("/admin/reservierungen/{$b->id}/status", ['status' => 'declined', 'status_note' => 'Ausgebucht'])->assertSessionHasNoErrors();

        $this->assertSame(ReservationStatus::Confirmed, $a->fresh()->status);
        $this->assertSame($user->id, $a->fresh()->handled_by);
        $this->assertSame(ReservationStatus::Declined, $b->fresh()->status);
        $this->assertSame('Ausgebucht', $b->fresh()->status_note);
        Event::assertDispatchedTimes(ReservationStatusChanged::class, 2);
    }

    public function test_invalid_transition_is_refused(): void
    {
        $user = User::factory()->create();
        $r = Reservation::factory()->create(['status' => ReservationStatus::Declined]);

        $this->actingAs($user)->patch("/admin/reservierungen/{$r->id}/status", ['status' => 'confirmed'])->assertSessionHasErrors('status');
        $this->assertSame(ReservationStatus::Declined, $r->fresh()->status);
    }

    public function test_owner_can_enter_phone_reservation(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/admin/reservierungen', [
            'date' => '2026-12-12', 'time' => '19:00', 'guests' => 30, 'name' => 'Musikverein', 'source' => 'phone',
        ])->assertSessionHasNoErrors();

        $r = Reservation::sole();
        $this->assertSame(ReservationStatus::Confirmed, $r->status);
        $this->assertSame('phone', $r->source);
    }

    public function test_calendar_aggregates_guests_per_day(): void
    {
        $user = User::factory()->create();
        Reservation::factory()->on('2026-12-11', '12:00')->create(['guests' => 4]);
        Reservation::factory()->on('2026-12-11', '19:00')->confirmed()->create(['guests' => 6]);
        Reservation::factory()->on('2026-12-11', '19:30')->create(['guests' => 9, 'status' => ReservationStatus::Declined]);
        ClosedDay::create(['date' => '2026-12-24', 'reason' => 'Heiliger Abend']);

        $this->actingAs($user)->get('/admin/kalender?monat=2026-12')->assertOk()->assertInertia(fn (Assert $page) => $page
            ->component('Admin/Calendar')
            ->where('month', '2026-12')
            ->has('days', 35) // 30.11. – 3.1.
            ->where('days.11.date', '2026-12-11')
            ->where('days.11.guests', 10)
            ->where('days.11.tables', 2)
            ->where('days.11.pending', 1)
            ->where('days.24.closed', true)
            ->where('days.24.closedReason', 'Heiliger Abend')
            ->where('days.9.isOpeningDay', false));
    }

    public function test_day_view_groups_reservations_by_time(): void
    {
        $user = User::factory()->create();
        Reservation::factory()->on('2026-12-11', '19:00')->create(['guests' => 4]);
        Reservation::factory()->on('2026-12-11', '19:00')->confirmed()->create(['guests' => 2]);
        Reservation::factory()->on('2026-12-11', '19:15')->confirmed()->create(['guests' => 3, 'source' => 'phone']);

        $this->actingAs($user)->get('/admin/tag/2026-12-11')->assertOk()->assertInertia(fn (Assert $page) => $page
            ->component('Admin/Day')
            ->has('timeline', 27) // 26 Slots + 19:15 aus manuellem Eintrag
            ->where('timeline.0.time', '10:00')
            ->where('timeline.18.time', '19:00')
            ->where('timeline.18.guests', 6)
            ->has('timeline.18.reservations', 2)
            ->where('timeline.19.time', '19:15')
            ->where('totals.guests', 9)
            ->where('totals.confirmedGuests', 5));
    }

    public function test_locked_day_disappears_from_booking_and_can_be_unlocked(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/admin/sperrtage', ['date' => '2026-12-11', 'reason' => 'Hochzeit'])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('closed_days', ['date' => '2026-12-11', 'reason' => 'Hochzeit']);

        auth()->logout();
        $this->get('/')->assertInertia(fn (Assert $page) => $page->missing('booking.calendar.2026-12-11'));
        $this->post('/reservierung', $this->validPayload(['date' => '2026-12-11']))->assertSessionHasErrors('time');

        $this->actingAs($user)->delete('/admin/sperrtage/2026-12-11');
        $this->assertDatabaseCount('closed_days', 0);
        $this->post('/reservierung', $this->validPayload(['date' => '2026-12-11']))->assertSessionHasNoErrors();
    }

    public function test_past_days_cannot_be_locked(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/admin/sperrtage', ['date' => '2026-12-05'])->assertSessionHasErrors('date');
    }
}
