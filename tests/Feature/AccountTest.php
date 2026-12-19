<?php

namespace Tests\Feature;

use App\Mail\PasswordResetMail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AccountTest extends TestCase
{
    use RefreshDatabase;

    public function test_account_page_requires_login(): void
    {
        $this->get('/admin/konto')->assertRedirect('/login');
    }

    public function test_owner_can_change_password(): void
    {
        $user = User::factory()->create(['password' => 'altes-passwort']);

        $this->actingAs($user)->from('/admin/konto')->put('/admin/konto/passwort', [
            'current_password' => 'altes-passwort',
            'password' => 'neues-passwort-123',
            'password_confirmation' => 'neues-passwort-123',
        ])->assertRedirect('/admin/konto')->assertSessionHasNoErrors();

        $this->assertTrue(Hash::check('neues-passwort-123', $user->fresh()->password));
    }

    public function test_wrong_current_password_is_rejected(): void
    {
        $user = User::factory()->create(['password' => 'altes-passwort']);

        $this->actingAs($user)->from('/admin/konto')->put('/admin/konto/passwort', [
            'current_password' => 'falsch',
            'password' => 'neues-passwort-123',
            'password_confirmation' => 'neues-passwort-123',
        ])->assertSessionHasErrors(['current_password' => 'Das aktuelle Passwort ist nicht korrekt.']);

        $this->assertTrue(Hash::check('altes-passwort', $user->fresh()->password));
    }

    public function test_new_password_must_be_confirmed_and_long_enough(): void
    {
        $user = User::factory()->create(['password' => 'altes-passwort']);

        $this->actingAs($user)->from('/admin/konto')->put('/admin/konto/passwort', [
            'current_password' => 'altes-passwort',
            'password' => 'kurz',
            'password_confirmation' => 'anders',
        ])->assertSessionHasErrors('password');
    }

    public function test_owner_can_update_name_and_email(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->from('/admin/konto')->patch('/admin/konto', [
            'name' => 'Thomas P.',
            'email' => 'neu@example.com',
        ])->assertSessionHasNoErrors();

        $this->assertSame('neu@example.com', $user->fresh()->email);
    }

    public function test_forgot_password_sends_styled_mail_and_reset_works(): void
    {
        Mail::fake();
        $user = User::factory()->create(['email' => 'thomas@example.com']);

        $this->from('/passwort-vergessen')->post('/passwort-vergessen', ['email' => 'thomas@example.com'])
            ->assertRedirect('/passwort-vergessen')->assertSessionHasNoErrors();

        $token = null;
        Mail::assertSent(PasswordResetMail::class, function (PasswordResetMail $m) use (&$token) {
            $token = $m->token;

            return $m->hasTo('thomas@example.com');
        });

        $this->get("/passwort-zuruecksetzen/{$token}?email=thomas@example.com")->assertOk();

        $this->post('/passwort-zuruecksetzen', [
            'token' => $token,
            'email' => 'thomas@example.com',
            'password' => 'ganz-neues-passwort',
            'password_confirmation' => 'ganz-neues-passwort',
        ])->assertRedirect('/login')->assertSessionHasNoErrors();

        $this->assertTrue(Hash::check('ganz-neues-passwort', $user->fresh()->password));
    }

    public function test_unknown_email_gets_same_answer_and_no_mail(): void
    {
        Mail::fake();

        $this->from('/passwort-vergessen')->post('/passwort-vergessen', ['email' => 'niemand@example.com'])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('inertia.flash_data.status');

        Mail::assertNothingSent();
    }

    public function test_invalid_token_is_rejected(): void
    {
        $user = User::factory()->create(['email' => 'thomas@example.com', 'password' => 'bleibt-gleich']);

        $this->from('/passwort-zuruecksetzen/falsch')->post('/passwort-zuruecksetzen', [
            'token' => 'falsch',
            'email' => 'thomas@example.com',
            'password' => 'ganz-neues-passwort',
            'password_confirmation' => 'ganz-neues-passwort',
        ])->assertSessionHasErrors('email');

        $this->assertTrue(Hash::check('bleibt-gleich', $user->fresh()->password));
    }

    public function test_reset_mail_renders_link(): void
    {
        $user = User::factory()->create(['email' => 'thomas@example.com']);

        $html = (new PasswordResetMail($user, 'abc123'))->render();

        $this->assertStringContainsString('/passwort-zuruecksetzen/abc123?email=thomas%40example.com', $html);
    }
}
