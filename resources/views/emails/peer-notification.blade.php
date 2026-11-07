<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ $emailSubject }}</title>
<style>
* { box-sizing: border-box; margin: 0; padding: 0; }
body { background: #f0f4f8; font-family: {{ $templateSettings['body_font_stack'] }}; font-size: {{ (int) $templateSettings['body_font_size'] }}px; color: {{ $templateSettings['body_text_color'] }}; }
.wrapper { max-width: 620px; margin: 32px auto; }
.header {
    background: {{ $templateSettings['header_background'] }};
    color: {{ $templateSettings['header_text_color'] }};
    padding: 24px 32px;
    border-radius: 12px 12px 0 0;
    display: flex;
    align-items: center;
}
.header-logo {
    width: 56px; height: 56px;
    background: #ffffff;
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    padding: 7px;
    flex-shrink: 0;
}
.header-logo img { display: block; width: 100%; height: 100%; object-fit: contain; }
.header-copy { padding-left: 20px; }
.header-title { color: #fff; font-size: 18px; font-weight: 700; line-height: 1.2; }
.header-sub { color: rgba(255,255,255,0.65); font-size: 11px; margin-top: 3px; line-height: 1.4; }
.accent-bar { height: 4px; background: {{ $templateSettings['accent_color'] }}; }
.body-card {
    background: #ffffff;
    padding: 36px 32px;
}
.greeting { font-size: {{ (int) $templateSettings['greeting_font_size'] }}px; font-weight: 600; color: #1e293b; margin-bottom: 20px; }
.email-body { font-family: {{ $templateSettings['body_font_stack'] }}; font-size: {{ (int) $templateSettings['body_font_size'] }}px; line-height: 1.75; color: {{ $templateSettings['body_text_color'] }}; word-break: break-word; }
.email-body p { margin: 0 0 12px; }
.email-body ul, .email-body ol { margin: 0 0 12px 22px; }
.email-body blockquote { margin: 10px 0; padding-left: 14px; border-left: 3px solid #F37021; color: #64748b; }
.email-body h1 { margin: 0 0 14px; font-size: 26px; line-height: 1.25; color: #1e293b; }
.email-body h2 { margin: 0 0 12px; font-size: 22px; line-height: 1.3; color: #1e293b; }
.email-body h3 { margin: 0 0 10px; font-size: 18px; line-height: 1.35; color: #1e293b; }
.email-body img { display: block; max-width: 100%; height: auto; margin: 12px 0; }
.divider { border: none; border-top: 1px solid #e2e8f0; margin: 28px 0; }
.footer {
    background: {{ $templateSettings['footer_background'] }};
    border: 1px solid #e2e8f0;
    border-top: none;
    border-radius: 0 0 12px 12px;
    padding: 18px 32px;
    text-align: center;
    font-family: {{ $templateSettings['body_font_stack'] }};
    font-size: {{ (int) $templateSettings['footer_font_size'] }}px;
    color: {{ $templateSettings['footer_text_color'] }};
    line-height: 1.6;
}
.footer a { color: {{ $templateSettings['accent_color'] }}; text-decoration: none; }
.badge {
    display: inline-block;
    background: #fff4ed;
    color: {{ $templateSettings['accent_color'] }};
    font-size: 11px;
    font-weight: 700;
    padding: 3px 10px;
    border-radius: 99px;
    border: 1px solid {{ $templateSettings['accent_color'] }};
    margin-bottom: 20px;
}
</style>
</head>
<body>
@php
    $logoPath = public_path('images/logo-undip.png');
    $logoSrc = asset('images/logo-undip.png');

    if (isset($message) && is_file($logoPath)) {
        $logoSrc = $message->embed($logoPath) ?: $logoSrc;
    }
@endphp
<div class="wrapper">
    <div class="header" style="background:{{ $templateSettings['header_background'] }};color:{{ $templateSettings['header_text_color'] }};">
        <div class="header-logo">
            <img src="{{ $logoSrc }}" width="46" height="46" alt="Logo Universitas Diponegoro">
        </div>
        <div class="header-copy">
            {!! $headerHtml !!}
        </div>
    </div>
    <div class="accent-bar" style="background:{{ $templateSettings['accent_color'] }};"></div>
    <div class="body-card">
        @if($badgeText !== '')
            <div class="badge" style="color:{{ $templateSettings['accent_color'] }};border-color:{{ $templateSettings['accent_color'] }};">{{ $badgeText }}</div>
        @endif
        <div class="greeting">
            {{ $greetingText }}
        </div>
        <div class="email-body">{!! $emailBody !!}</div>
        @if(($responseUrl || $responsePreview) && $responseType !== 'none')
            <div style="margin-top:24px;padding:20px;border:1px solid #e2e8f0;border-radius:10px;background:#f8fafc;">
                <p style="margin:0 0 12px;font-size:13px;font-weight:700;color:#334155;">
                    {{ $responseQuestion ?: __('app.newsletter_response_email_prompt') }}
                </p>
                @if($responseType === 'yes_no')
                    <a href="{{ $responseUrl ? $responseUrl . '?choice=yes' : '#response-preview' }}" style="display:inline-block;margin:0 8px 6px 0;padding:9px 18px;border-radius:6px;background:#15803d;color:#fff;text-decoration:none;font-weight:700;">{{ __('app.newsletter_response_yes') }}</a>
                    <a href="{{ $responseUrl ? $responseUrl . '?choice=no' : '#response-preview' }}" style="display:inline-block;margin:0 8px 6px 0;padding:9px 18px;border-radius:6px;background:#dc2626;color:#fff;text-decoration:none;font-weight:700;">{{ __('app.newsletter_response_no') }}</a>
                @elseif($responseType === 'options')
                    @foreach($responseOptions as $option)
                        <a href="{{ $responseUrl ? $responseUrl . '?choice=' . rawurlencode($option) : '#response-preview' }}" style="display:inline-block;margin:0 8px 6px 0;padding:9px 14px;border-radius:6px;background:#F37021;color:#fff;text-decoration:none;font-weight:700;">{{ $option }}</a>
                    @endforeach
                @else
                    <a href="{{ $responseUrl ?: '#response-preview' }}" style="display:inline-block;padding:10px 18px;border-radius:6px;background:#F37021;color:#fff;text-decoration:none;font-weight:700;">{{ __('app.newsletter_response_button') }}</a>
                @endif
            </div>
        @endif
        <hr class="divider">
    </div>
    @if($footerHtml !== '')
        <div class="footer" style="background:{{ $templateSettings['footer_background'] }};color:{{ $templateSettings['footer_text_color'] }};font-size:{{ (int) $templateSettings['footer_font_size'] }}px;">{!! $footerHtml !!}</div>
    @endif
    @if($trackingUrl)
        <img src="{{ $trackingUrl }}" width="1" height="1" alt="" style="display:block;border:0;width:1px;height:1px;">
    @endif
</div>
</body>
</html>
