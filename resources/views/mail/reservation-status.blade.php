@php
    $g = config('gasthaus');
    $when = $r->date->locale('de')->isoFormat('dddd, D. MMMM').' um '.$r->time.' Uhr';
    $copy = match ($status) {
        'confirmed' => [
            'kicker' => 'Reservierung bestätigt',
            'title' => 'Wir freuen uns auf Ihren Besuch!',
            'preheader' => "Ihr Tisch am {$when} ist reserviert.",
        ],
        'declined' => [
            'kicker' => 'Ihre Anfrage',
            'title' => 'Leider ist an diesem Termin kein Tisch frei',
            'preheader' => "Für {$when} können wir Ihnen leider keinen Tisch anbieten.",
        ],
        'cancelled' => [
            'kicker' => 'Reservierung storniert',
            'title' => 'Ihre Reservierung wurde storniert',
            'preheader' => "Ihre Reservierung für {$when} wurde storniert.",
        ],
    };
@endphp
@extends('mail.layout', ['title' => $copy['kicker']])

@section('preheader'){{ $copy['preheader'] }}@endsection

@section('content')
    <p style="margin:0 0 4px; font-size:13px; letter-spacing:3px; text-transform:uppercase; color:{{ $status === 'confirmed' ? '#34502e' : '#9a3328' }};">
        {{ $status === 'confirmed' ? '✓ ' : '' }}{{ $copy['kicker'] }}
    </p>
    <h1 style="margin:0 0 16px; font-family:Georgia, 'Times New Roman', Times, serif; font-size:28px; line-height:1.25; font-weight:normal; color:#482a13;">{{ $copy['title'] }}</h1>

    <p style="margin:0 0 14px;">Grüß Gott {{ $r->name }},</p>

    @if ($status === 'confirmed')
        <p style="margin:0;">
            vielen Dank für Ihre Reservierung im {{ $g['name'] }}! Ihr Tisch ist für Sie reserviert –
            wir freuen uns schon darauf, Sie bei uns in Vorderberg zu bewirten.
        </p>
    @elseif ($status === 'declined')
        <p style="margin:0;">
            vielen Dank für Ihre Anfrage im {{ $g['name'] }}. Leider können wir Ihnen für den gewünschten Termin
            keinen Tisch anbieten – das tut uns sehr leid.
        </p>
    @else
        <p style="margin:0;">
            Ihre Reservierung im {{ $g['name'] }} wurde storniert. Der Tisch ist für Sie nicht mehr reserviert.
        </p>
    @endif

    @include('mail.partials.details', ['r' => $r])

    @if ($r->status_note)
        <p style="margin:18px 0 0; padding:12px 16px; border-radius:8px; background-color:{{ $status === 'confirmed' ? '#eef1e6' : '#f6e6e1' }}; font-size:15px; color:#482a13;">
            <strong>Nachricht von uns:</strong> {{ $r->status_note }}
        </p>
    @endif

    @if ($status === 'confirmed')
        <p style="margin:20px 0 0;">
            Sollten Sie doch verhindert sein oder sich die Personenanzahl ändern, geben Sie uns bitte kurz Bescheid –
            telefonisch unter <a href="tel:{{ $g['contact']['phone_link'] }}" style="color:#946726; font-weight:bold;">{{ $g['contact']['phone'] }}</a>
            oder einfach als Antwort auf diese E-Mail.
        </p>
        @include('mail.partials.button', ['url' => $g['contact']['maps_url'], 'label' => 'Route planen', 'variant' => 'forest'])
    @elseif ($status === 'declined')
        <p style="margin:20px 0 0;">
            Vielleicht klappt es an einem anderen Tag? Wir haben Donnerstag bis Sonntag von 10 bis 24 Uhr für Sie geöffnet.
            Gerne können Sie einen neuen Termin anfragen oder uns unter
            <a href="tel:{{ $g['contact']['phone_link'] }}" style="color:#946726; font-weight:bold;">{{ $g['contact']['phone'] }}</a> anrufen.
        </p>
        @include('mail.partials.button', ['url' => url('/#reservieren'), 'label' => 'Anderen Termin anfragen'])
    @else
        <p style="margin:20px 0 0;">
            Falls es sich um ein Missverständnis handelt oder Sie einen neuen Termin möchten, melden Sie sich gerne
            unter <a href="tel:{{ $g['contact']['phone_link'] }}" style="color:#946726; font-weight:bold;">{{ $g['contact']['phone'] }}</a>
            oder antworten Sie einfach auf diese E-Mail.
        </p>
        @include('mail.partials.button', ['url' => url('/#reservieren'), 'label' => 'Neu reservieren'])
    @endif
@endsection
