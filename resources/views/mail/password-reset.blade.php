@extends('mail.layout', ['title' => 'Passwort zurücksetzen'])

@section('preheader')Hier kannst du ein neues Passwort für das Dashboard festlegen.@endsection

@section('signature')
    <span style="font-style:italic; color:#5e3819;">Deine Website – {{ config('gasthaus.name') }}</span>
@endsection

@section('content')
    <p style="margin:0 0 4px; font-size:13px; letter-spacing:3px; text-transform:uppercase; color:#946726;">Dashboard</p>
    <h1 style="margin:0 0 14px; font-family:Georgia, 'Times New Roman', Times, serif; font-size:28px; line-height:1.25; font-weight:normal; color:#482a13;">Passwort zurücksetzen</h1>
    <p style="margin:0;">Servus {{ $name }},</p>
    <p style="margin:12px 0 0;">
        für dein Konto im Dashboard wurde ein neues Passwort angefordert. Klick auf den Button,
        um ein neues Passwort festzulegen. Der Link ist {{ $minutes }} Minuten gültig.
    </p>

    @include('mail.partials.button', ['url' => $url, 'label' => 'Neues Passwort festlegen', 'variant' => 'forest'])

    <p style="margin:18px 0 0; font-size:14px; color:#7a4a26;">
        Du hast das nicht angefordert? Dann kannst du diese E-Mail einfach ignorieren – dein Passwort bleibt unverändert.
    </p>
    <p style="margin:14px 0 0; font-size:12px; color:#946726; word-break:break-all;">
        Falls der Button nicht funktioniert, kopiere diesen Link in den Browser:<br>
        <a href="{{ $url }}" style="color:#946726;">{{ $url }}</a>
    </p>
@endsection
