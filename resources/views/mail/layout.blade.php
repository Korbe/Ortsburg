@php
    $g = config('gasthaus');
    $logoPath = public_path('images/mail-logo.png');
    // Im echten Versand wird das Logo eingebettet (funktioniert ohne externe Bilder),
    // in der Browser-Vorschau per URL geladen.
    $logoSrc = isset($message) ? $message->embed($logoPath) : asset('images/mail-logo.png');
    $serif = "Georgia, 'Times New Roman', Times, serif";
@endphp
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light">
    <meta name="supported-color-schemes" content="light">
    <title>{{ $title ?? $g['name'] }}</title>
    <style>
        @media only screen and (max-width: 620px) {
            .container { width: 100% !important; }
            .px { padding-left: 22px !important; padding-right: 22px !important; }
            .detail-label { width: 96px !important; }
        }
        a { color: #946726; }
    </style>
</head>
<body style="margin:0; padding:0; background-color:#22150a; -webkit-text-size-adjust:100%;">
    {{-- Vorschautext im Posteingang --}}
    <div style="display:none; max-height:0; overflow:hidden; mso-hide:all;">@yield('preheader')&#8203;&nbsp;&#8203;&nbsp;&#8203;&nbsp;&#8203;&nbsp;&#8203;&nbsp;</div>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#22150a;">
        <tr>
            <td align="center" style="padding:28px 12px 36px;">
                <table role="presentation" class="container" width="600" cellpadding="0" cellspacing="0" border="0" style="width:600px; max-width:600px;">

                    {{-- Kopf: Holz mit Logo aus der Navigation --}}
                    <tr>
                        <td align="center" style="background-color:#33200f; border-radius:14px 14px 0 0; padding:26px 24px 22px; border-bottom:2px solid #b8863b;">
                            <a href="{{ url('/') }}" style="text-decoration:none;">
                                <img src="{{ $logoSrc }}" width="155" height="47" alt="Gasthaus Ortsburg" style="display:block; width:155px; height:auto; border:0;">
                            </a>
                        </td>
                    </tr>

                    {{-- Karo-Band wie auf der Website --}}
                    <tr>
                        <td style="font-size:0; line-height:0;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                                @foreach ([['#ba5047', '#ce8278'], ['#ce8278', '#fbf3e4']] as $row)
                                    <tr>
                                        @for ($i = 0; $i < 30; $i++)
                                            <td height="7" style="height:7px; background-color:{{ $row[$i % 2] }}; font-size:0; line-height:0;">&nbsp;</td>
                                        @endfor
                                    </tr>
                                @endforeach
                            </table>
                        </td>
                    </tr>

                    {{-- Inhalt auf Pergament --}}
                    <tr>
                        <td class="px" style="background-color:#fdf8ec; padding:38px 44px 34px; font-family:{{ $serif }}; font-size:16px; line-height:1.6; color:#2b1c10; border-left:1px solid #e8cb8c; border-right:1px solid #e8cb8c;">
                            @yield('content')

                            <p style="margin:30px 0 0; font-family:{{ $serif }}; font-size:16px; color:#2b1c10;">
                                @hasSection('signature')
                                    @yield('signature')
                                @else
                                    Herzliche Grüße aus Vorderberg<br>
                                    <span style="font-style:italic; color:#5e3819;">{{ $g['owner'] }} &amp; Team</span>
                                @endif
                            </p>
                        </td>
                    </tr>

                    {{-- Fuß: Holz mit Kontakt --}}
                    <tr>
                        <td align="center" class="px" style="background-color:#33200f; border-radius:0 0 14px 14px; border-top:2px solid #b8863b; padding:26px 32px 28px; font-family:{{ $serif }}; font-size:13px; line-height:1.7; color:#e8cb8c;">
                            <p style="margin:0 0 6px; font-size:15px; letter-spacing:2px; text-transform:uppercase; color:#d6a756;">{{ $g['name'] }}</p>
                            <p style="margin:0;">
                                {{ $g['contact']['street'] }} · {{ $g['contact']['zip'] }} {{ $g['contact']['city'] }} · {{ $g['contact']['region'] }}<br>
                                Tel. <a href="tel:{{ $g['contact']['phone_link'] }}" style="color:#f2e0b5; text-decoration:none;">{{ $g['contact']['phone'] }}</a>
                                · <a href="mailto:{{ $g['contact']['email'] }}" style="color:#f2e0b5; text-decoration:none;">{{ $g['contact']['email'] }}</a><br>
                                Donnerstag – Sonntag · 10:00 – 24:00 Uhr
                            </p>
                            <p style="margin:14px 0 0; font-size:12px; color:#b39466;">
                                <a href="{{ url('/') }}" style="color:#b39466;">Website</a> ·
                                <a href="{{ url('/impressum') }}" style="color:#b39466;">Impressum</a> ·
                                <a href="{{ url('/datenschutz') }}" style="color:#b39466;">Datenschutz</a>
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
