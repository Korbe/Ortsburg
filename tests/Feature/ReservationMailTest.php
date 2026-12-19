<?php

namespace Tests\Feature;

use App\Enums\ReservationStatus;
use App\Mail\NewReservationRequest;
use App\Mail\ReservationStatusMail;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ReservationMailTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->travelTo(now()->setTimezone('Europe/Vienna')->setDate(2026, 12, 9)->setTime(12, 0));
        config(['gasthaus.reservations.notify_email' => 'thomas@example.com']);
    }

    public function test_owner_gets_mail_for_new_online_request(): void
    {
        Mail::fake();

        $this->from('/')->post('/reservierung', [
            'date' => '2026-12-11', 'time' => '18:30', 'guests' => 4,
            'name' => 'Maria Huber', 'email' => 'maria@example.com', 'phone' => '0664 1234567',
            'message' => 'Mit Kinderstuhl', 'privacy' => true, 'website' => '',
        ])->assertSessionHasNoErrors();

        Mail::assertSent(NewReservationRequest::class, fn (NewReservationRequest $m) => $m->hasTo('thomas@example.com')
            && $m->hasReplyTo('maria@example.com')
            && str_contains($m->envelope()->subject, 'Maria Huber'));
        Mail::assertNotSent(ReservationStatusMail::class);
    }

    public function test_request_is_saved_even_if_mail_server_fails(): void
    {
        Mail::shouldReceive('to')->andThrow(new \RuntimeException('SMTP down'));

        $this->from('/')->post('/reservierung', [
            'date' => '2026-12-11', 'time' => '18:30', 'guests' => 2,
            'name' => 'Max', 'email' => 'max@example.com', 'phone' => '0664 1234567',
            'privacy' => true, 'website' => '',
        ])->assertRedirect('/')->assertSessionHasNoErrors();

        $this->assertSame(1, Reservation::count());
    }

    /** @return array<string, array{ReservationStatus, ReservationStatus, string}> */
    public static function guestTransitions(): array
    {
        return [
            'bestätigt' => [ReservationStatus::Pending, ReservationStatus::Confirmed, 'bestätigt'],
            'abgelehnt' => [ReservationStatus::Pending, ReservationStatus::Declined, 'Reservierungsanfrage'],
            'storniert' => [ReservationStatus::Confirmed, ReservationStatus::Cancelled, 'storniert'],
        ];
    }

    #[DataProvider('guestTransitions')]
    public function test_guest_is_informed_about_status_change(ReservationStatus $from, ReservationStatus $to, string $subject): void
    {
        Mail::fake();
        $r = Reservation::factory()->on('2026-12-11', '19:00')->create(['status' => $from, 'email' => 'gast@example.com']);

        $this->actingAs(User::factory()->create())
            ->patch("/admin/reservierungen/{$r->id}/status", ['status' => $to->value, 'status_note' => 'Leider Festsaal belegt'])
            ->assertSessionHas('inertia.flash_data.toast', fn ($t) => str_contains($t, 'per E-Mail informiert'));

        Mail::assertSent(ReservationStatusMail::class, fn (ReservationStatusMail $m) => $m->hasTo('gast@example.com')
            && str_contains($m->envelope()->subject, $subject));

        $html = (new ReservationStatusMail($r->fresh()))->render();
        $this->assertStringContainsString('Leider Festsaal belegt', $html);
        $this->assertStringContainsString('Freitag, 11. Dezember 2026', $html);
    }

    public function test_reopening_sends_no_mail(): void
    {
        Mail::fake();
        $r = Reservation::factory()->on('2026-12-11', '19:00')->create(['status' => ReservationStatus::Declined]);

        $this->actingAs(User::factory()->create())
            ->patch("/admin/reservierungen/{$r->id}/status", ['status' => 'pending']);

        Mail::assertNothingSent();
    }

    public function test_no_mail_without_guest_email(): void
    {
        Mail::fake();
        $r = Reservation::factory()->on('2026-12-11', '19:00')->create(['status' => ReservationStatus::Confirmed, 'email' => '']);

        $this->actingAs(User::factory()->create())
            ->patch("/admin/reservierungen/{$r->id}/status", ['status' => 'cancelled'])
            ->assertSessionHas('inertia.flash_data.toast', fn ($t) => str_contains($t, 'keine E-Mail-Adresse'));

        Mail::assertNothingSent();
    }

    public function test_owner_mail_renders_with_details(): void
    {
        $r = Reservation::factory()->on('2026-12-11', '19:00')->create(['name' => 'Familie Gruber', 'guests' => 6, 'message' => 'Geburtstag']);

        $html = (new NewReservationRequest($r))->render();

        $this->assertStringContainsString('Familie Gruber', $html);
        $this->assertStringContainsString('6 Personen', $html);
        $this->assertStringContainsString('Geburtstag', $html);
        $this->assertStringContainsString('/admin/tag/2026-12-11', $html);
        // Logo wird eingebettet (beim Rendern als data-URI)
        $this->assertStringContainsString('<img src="data:image/png;base64,', $html);
    }
}
