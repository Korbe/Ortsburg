{{-- Goldener Button wie auf der Website. Erwartet $url, $label, optional $variant = gold|forest --}}
@php
    $bg = ($variant ?? 'gold') === 'forest' ? '#34502e' : '#b8863b';
    $border = ($variant ?? 'gold') === 'forest' ? '#263c22' : '#946726';
@endphp
<table role="presentation" cellpadding="0" cellspacing="0" border="0" style="margin:26px 0 6px;">
    <tr>
        <td align="center" bgcolor="{{ $bg }}" style="border-radius:999px; background-color:{{ $bg }}; border:1px solid {{ $border }};">
            <a href="{{ $url }}" target="_blank" style="display:inline-block; padding:13px 30px; font-family:Georgia, 'Times New Roman', Times, serif; font-size:15px; font-weight:bold; letter-spacing:1.5px; text-transform:uppercase; color:#fdf8ec; text-decoration:none; border-radius:999px;">{{ $label }}</a>
        </td>
    </tr>
</table>
