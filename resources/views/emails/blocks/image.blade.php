@if ($b['url'] !== '')
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
    <tr>
        <td align="center" style="padding:12px 32px;">
            @if ($b['link'] !== '')<a href="{{ $b['link'] }}" target="_blank" style="text-decoration:none;">@endif
            <img src="{{ $b['url'] }}" alt="{{ $b['alt'] }}" width="626" style="display:block;width:100%;max-width:626px;height:auto;border:0;">
            @if ($b['link'] !== '')</a>@endif
        </td>
    </tr>
</table>
@endif
