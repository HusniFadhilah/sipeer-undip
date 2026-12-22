@if ($b['link'] !== '' && $b['label'] !== '')
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
    <tr>
        <td align="center" style="padding:16px 32px;">
            <table role="presentation" cellpadding="0" cellspacing="0" border="0">
                <tr>
                    <td align="center" style="background-color:{{ $b['background'] }};border-radius:4px;">
                        <a href="{{ $b['link'] }}" target="_blank" style="display:inline-block;padding:12px 28px;font-family:{{ $font }};font-size:15px;font-weight:bold;color:#ffffff;text-decoration:none;">{{ $b['label'] }}</a>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
@endif
