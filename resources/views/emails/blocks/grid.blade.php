@php($rows = array_chunk($b['cards'], 2))
@if ($rows !== [])
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
    @foreach ($rows as $row)
        <tr data-grid-row="{{ $loop->iteration }}">
            @foreach ($row as $card)
                <td width="50%" valign="top" style="width:50%;padding:12px 16px;font-family:{{ $font }};">
                    @if ($card['image_url'] !== '')
                        <img src="{{ $card['image_url'] }}" alt="{{ $card['title'] }}" width="298" style="display:block;width:100%;max-width:298px;height:auto;border:0;margin-bottom:10px;">
                    @endif
                    @if ($card['title'] !== '')
                        <div style="font-size:16px;line-height:22px;font-weight:bold;color:{{ $s['title_color'] }};margin-bottom:6px;">{{ $card['title'] }}</div>
                    @endif
                    @if ($card['summary'] !== '')
                        <div style="font-size:13px;line-height:20px;color:{{ $s['body_color'] }};margin-bottom:8px;">{!! nl2br(e($card['summary'])) !!}</div>
                    @endif
                    @if ($card['link'] !== '')
                        <a href="{{ $card['link'] }}" target="_blank" style="font-size:13px;font-weight:bold;color:{{ $s['accent'] }};text-decoration:underline;">{{ $card['link_label'] !== '' ? $card['link_label'] : $card['link'] }}</a>
                    @endif
                </td>
            @endforeach
            @if (count($row) < 2)
                <td width="50%" style="width:50%;">&nbsp;</td>
            @endif
        </tr>
    @endforeach
</table>
@endif
