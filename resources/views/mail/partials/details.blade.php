{{-- Reservierungsdetails als Tabelle. Erwartet $r und optional $contact (bool) --}}
@php
    $serif = "Georgia, 'Times New Roman', Times, serif";
    $rows = [
        'Datum' => $r->date->locale('de')->isoFormat('dddd, D. MMMM YYYY'),
        'Uhrzeit' => $r->time.' Uhr',
        'Personen' => $r->guests.' '.($r->guests === 1 ? 'Person' : 'Personen'),
        'Name' => $r->name,
    ];
@endphp
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin:22px 0 4px; border:1px solid #e8cb8c; border-radius:10px; background-color:#f9efd6;">
    <tr>
        <td style="padding:16px 20px;">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                @foreach ($rows as $label => $value)
                    <tr>
                        <td class="detail-label" width="110" valign="top" style="padding:5px 0; font-family:{{ $serif }}; font-size:13px; letter-spacing:1px; text-transform:uppercase; color:#946726;">{{ $label }}</td>
                        <td valign="top" style="padding:5px 0; font-family:{{ $serif }}; font-size:16px; font-weight:bold; color:#2b1c10;">{{ $value }}</td>
                    </tr>
                @endforeach
                @if (! empty($contact))
                    <tr>
                        <td class="detail-label" width="110" valign="top" style="padding:5px 0; font-family:{{ $serif }}; font-size:13px; letter-spacing:1px; text-transform:uppercase; color:#946726;">Telefon</td>
                        <td valign="top" style="padding:5px 0; font-family:{{ $serif }}; font-size:16px; font-weight:bold;"><a href="tel:{{ preg_replace('/[^\d+]/', '', $r->phone) }}" style="color:#2b1c10;">{{ $r->phone }}</a></td>
                    </tr>
                    <tr>
                        <td class="detail-label" width="110" valign="top" style="padding:5px 0; font-family:{{ $serif }}; font-size:13px; letter-spacing:1px; text-transform:uppercase; color:#946726;">E-Mail</td>
                        <td valign="top" style="padding:5px 0; font-family:{{ $serif }}; font-size:16px; font-weight:bold; word-break:break-all;"><a href="mailto:{{ $r->email }}" style="color:#2b1c10;">{{ $r->email }}</a></td>
                    </tr>
                @endif
            </table>
            @if ($r->message)
                <p style="margin:12px 0 0; padding:12px 14px; border-left:3px solid #b8863b; background-color:#fdf8ec; font-family:{{ $serif }}; font-size:15px; font-style:italic; color:#482a13;">„{{ $r->message }}“</p>
            @endif
        </td>
    </tr>
</table>
