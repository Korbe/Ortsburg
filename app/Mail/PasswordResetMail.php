<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/** Link zum Zurücksetzen des Passworts, im Look der Website. */
class PasswordResetMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public User $user, public string $token) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Passwort zurücksetzen – '.config('gasthaus.name').' Dashboard');
    }

    public function content(): Content
    {
        return new Content(view: 'mail.password-reset', with: [
            'name' => $this->user->name,
            'url' => route('password.reset', ['token' => $this->token, 'email' => $this->user->email]),
            'minutes' => config('auth.passwords.users.expire', 60),
        ]);
    }
}
