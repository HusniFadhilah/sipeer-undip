@php($paragraphs = array_values(array_filter(preg_split('/\R\s*\R/u', $b['text']) ?: [], fn ($p) => trim($p) !== '')))
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
    <tr>
        <td style="padding:16px 32px;font-family:{{ $font }};font-size:15px;line-height:24px;color:{{ $s['body_color'] }};">
            @foreach ($paragraphs as $paragraph)
                <p style="margin:0 0 14px;font-family:{{ $font }};font-size:15px;line-height:24px;color:{{ $s['body_color'] }};">{!! nl2br(\App\Services\NewsletterBlockRenderer::inline(trim($paragraph))) !!}</p>
            @endforeach
        </td>
    </tr>
</table>
