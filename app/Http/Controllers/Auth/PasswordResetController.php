<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;
use Throwable;

/** „Passwort vergessen“: Link per E-Mail anfordern und neues Passwort setzen. */
class PasswordResetController extends Controller
{
    public function request(): Response
    {
        return Inertia::render('Auth/ForgotPassword');
    }

    public function email(Request $request): RedirectResponse
    {
        $request->validate(['email' => ['required', 'email']], [
            'email.required' => 'Bitte E-Mail-Adresse eingeben.',
            'email.email' => 'Bitte eine gültige E-Mail-Adresse eingeben.',
        ]);

        try {
            Password::sendResetLink($request->only('email'));
        } catch (Throwable $e) {
            Log::error('Passwort-Reset-Mail fehlgeschlagen', ['error' => $e->getMessage()]);

            throw ValidationException::withMessages([
                'email' => 'Die E-Mail konnte gerade nicht verschickt werden. Bitte später erneut versuchen.',
            ]);
        }

        // Immer dieselbe Antwort – verrät nicht, ob die Adresse ein Konto hat
        return Inertia::flash('status', 'Falls zu dieser Adresse ein Konto gehört, ist jetzt eine E-Mail mit einem Link zum Zurücksetzen unterwegs. Der Link ist 60 Minuten gültig.')->back();
    }

    public function edit(Request $request, string $token): Response
    {
        return Inertia::render('Auth/ResetPassword', [
            'token' => $token,
            'email' => (string) $request->query('email', ''),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', PasswordRule::min(8)],
        ], [
            'email.required' => 'Bitte E-Mail-Adresse eingeben.',
            'password.required' => 'Bitte ein neues Passwort eingeben.',
            'password.confirmed' => 'Die beiden Passwörter stimmen nicht überein.',
            'password.min' => 'Das Passwort muss mindestens 8 Zeichen lang sein.',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->forceFill([
                    'password' => $password,
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            },
        );

        if ($status !== Password::PASSWORD_RESET) {
            throw ValidationException::withMessages([
                'email' => match ($status) {
                    Password::INVALID_TOKEN => 'Der Link ist abgelaufen oder ungültig. Bitte fordere einen neuen an.',
                    Password::RESET_THROTTLED => 'Bitte warte kurz, bevor du es erneut versuchst.',
                    default => 'Zu dieser E-Mail-Adresse gibt es kein Konto.',
                },
            ]);
        }

        Inertia::flash('status', 'Dein Passwort wurde geändert. Du kannst dich jetzt anmelden.');

        return redirect()->route('login');
    }
}
