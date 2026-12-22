@php($paragraphs = array_values(array_filter(preg_split('/\R\s*\R/u', $b['text']) ?: [], fn ($p) => trim($p) !== '')))
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:{{ $b['background'] }};">
    <tr>
        <td align="center" style="padding:24px 32px;font-family:{{ $font }};font-size:12px;line-height:18px;color:#ffffff;">
            @if ($b['socials'] !== [])
                <div style="margin-bottom:12px;">
                    @foreach ($b['socials'] as $social)
                        @if ($social['label'] !== '')
                            @if ($social['url'] !== '')
                                <a href="{{ $social['url'] }}" target="_blank" style="color:#ffffff;text-decoration:underline;font-size:13px;">{{ $social['label'] }}</a>
                            @else
                                <span style="color:#ffffff;font-size:13px;">{{ $social['label'] }}</span>
                            @endif
                            @if (! $loop->last)<span style="color:#ffffff;">&nbsp;|&nbsp;</span>@endif
                        @endif
                    @endforeach
                </div>
            @endif
            @foreach ($paragraphs as $paragraph)
                <p style="margin:0 0 8px;font-family:{{ $font }};font-size:12px;line-height:18px;color:#ffffff;">{!! nl2br(e(trim($paragraph))) !!}</p>
            @endforeach
        </td>
    </tr>
</table>
