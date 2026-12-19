<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Inertia\Inertia;
use Inertia\Response;

/** Eigenes Konto: Name, E-Mail und Passwort ändern. */
class AccountController extends Controller
{
    public function edit(Request $request): Response
    {
        return Inertia::render('Admin/Account', [
            'account' => $request->user()->only('name', 'email'),
        ]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = $request->user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users')->ignore($user->id)],
        ], [
            'name.required' => 'Bitte einen Namen eingeben.',
            'email.required' => 'Bitte eine E-Mail-Adresse eingeben.',
            'email.email' => 'Bitte eine gültige E-Mail-Adresse eingeben.',
            'email.unique' => 'Diese E-Mail-Adresse wird bereits verwendet.',
        ]);

        $user->update($data);

        return Inertia::flash('toast', 'Kontodaten gespeichert')->back();
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ], [
            'current_password.required' => 'Bitte das aktuelle Passwort eingeben.',
            'current_password.current_password' => 'Das aktuelle Passwort ist nicht korrekt.',
            'password.required' => 'Bitte ein neues Passwort eingeben.',
            'password.confirmed' => 'Die beiden neuen Passwörter stimmen nicht überein.',
            'password.min' => 'Das neue Passwort muss mindestens 8 Zeichen lang sein.',
        ]);

        $request->user()->update(['password' => $data['password']]);

        // Andere angemeldete Geräte (z. B. ein vergessenes Tablet) abmelden
        Auth::logoutOtherDevices($data['password']);
        $request->session()->regenerate();

        return Inertia::flash('toast', 'Passwort geändert')->back();
    }
}
