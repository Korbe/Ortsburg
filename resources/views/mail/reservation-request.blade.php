@extends('mail.layout', ['title' => 'Neue Reservierungsanfrage'])

@section('preheader'){{ $r->name }} möchte am {{ $r->date->locale('de')->isoFormat('dd, D.M.') }} um {{ $r->time }} Uhr mit {{ $r->guests }} {{ $r->guests === 1 ? 'Person' : 'Personen' }} kommen.@endsection

@section('signature')
    <span style="font-style:italic; color:#5e3819;">Deine Website – {{ config('gasthaus.name') }}</span>
@endsection

@section('content')
    <p style="margin:0 0 4px; font-size:13px; letter-spacing:3px; text-transform:uppercase; color:#946726;">Neue Anfrage</p>
    <h1 style="margin:0 0 14px; font-family:Georgia, 'Times New Roman', Times, serif; font-size:28px; line-height:1.25; font-weight:normal; color:#482a13;">Servus Thomas, es gibt eine neue Reservierung!</h1>
    <p style="margin:0;">
        Über die Website ist gerade eine Reservierungsanfrage eingegangen. Sie wartet auf deine Bestätigung –
        der Gast bekommt automatisch eine E-Mail, sobald du sie im Dashboard bestätigst oder ablehnst.
    </p>

    @include('mail.partials.details', ['r' => $r, 'contact' => true])

    @include('mail.partials.button', ['url' => $dashboardUrl, 'label' => 'Im Dashboard öffnen'])

    <p style="margin:14px 0 0; font-size:14px; color:#7a4a26;">
        Tipp: Wenn du direkt auf diese Mail antwortest, geht die Antwort an {{ $r->name }}.
    </p>
@endsection
