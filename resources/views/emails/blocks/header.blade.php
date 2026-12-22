<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:{{ $b['background'] }};">
    <tr>
        <td align="center" style="padding:28px 32px;font-family:{{ $font }};color:#ffffff;">
            @if ($b['logo_url'] !== '')
                <img src="{{ $b['logo_url'] }}" alt="{{ $b['title'] }}" height="56" style="display:block;margin:0 auto 14px;border:0;height:56px;width:auto;">
            @endif
            @if ($b['edition'] !== '')
                <div style="font-size:12px;letter-spacing:1px;text-transform:uppercase;color:#ffffff;opacity:0.85;margin-bottom:6px;">{{ $b['edition'] }}</div>
            @endif
            @if ($b['title'] !== '')
                <div style="font-size:26px;line-height:32px;font-weight:bold;color:#ffffff;">{{ $b['title'] }}</div>
            @endif
            @if ($b['subtitle'] !== '')
                <div style="font-size:14px;line-height:20px;color:#ffffff;margin-top:6px;">{{ $b['subtitle'] }}</div>
            @endif
        </td>
    </tr>
</table>
