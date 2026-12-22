<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
    <tr>
        <td style="padding:16px 32px;font-family:{{ $font }};">
            @if ($b['image_url'] !== '')
                <img src="{{ $b['image_url'] }}" alt="{{ $b['title'] }}" width="626" style="display:block;width:100%;max-width:626px;height:auto;border:0;margin-bottom:14px;">
            @endif
            @if ($b['title'] !== '')
                <div style="font-size:20px;line-height:26px;font-weight:bold;color:{{ $s['title_color'] }};margin-bottom:8px;">@if ($b['link'] !== '')<a href="{{ $b['link'] }}" target="_blank" style="color:{{ $s['title_color'] }};text-decoration:none;">{{ $b['title'] }}</a>@else{{ $b['title'] }}@endif</div>
            @endif
            @if ($b['summary'] !== '')
                <div style="font-size:14px;line-height:22px;color:{{ $s['body_color'] }};margin-bottom:14px;">{!! nl2br(e($b['summary'])) !!}</div>
            @endif
            @if ($b['link'] !== '' && $b['button_label'] !== '')
                <table role="presentation" cellpadding="0" cellspacing="0" border="0">
                    <tr>
                        <td style="background-color:{{ $s['accent'] }};border-radius:4px;">
                            <a href="{{ $b['link'] }}" target="_blank" style="display:inline-block;padding:10px 20px;font-family:{{ $font }};font-size:14px;font-weight:bold;color:#ffffff;text-decoration:none;">{{ $b['button_label'] }}</a>
                        </td>
                    </tr>
                </table>
            @endif
        </td>
    </tr>
</table>
