<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ $emailSubject }}</title>
<style>
* { box-sizing: border-box; margin: 0; padding: 0; }
body { background: #f0f4f8; font-family: Arial, Helvetica, sans-serif; font-size: 14px; color: #334155; }
.wrapper { max-width: 620px; margin: 32px auto; }
.header {
    background: #002060;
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
.accent-bar { height: 4px; background: linear-gradient(90deg, #F37021, #c2400a); }
.body-card {
    background: #ffffff;
    padding: 36px 32px;
}
.greeting { font-size: 15px; font-weight: 600; color: #1e293b; margin-bottom: 20px; }
.email-body { font-size: 14px; line-height: 1.75; color: #475569; word-break: break-word; }
.email-body p { margin: 0 0 12px; }
.email-body ul, .email-body ol { margin: 0 0 12px 22px; }
.email-body blockquote { margin: 10px 0; padding-left: 14px; border-left: 3px solid #F37021; color: #64748b; }
.divider { border: none; border-top: 1px solid #e2e8f0; margin: 28px 0; }
.footer {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-top: none;
    border-radius: 0 0 12px 12px;
    padding: 18px 32px;
    text-align: center;
    font-size: 11px;
    color: #94a3b8;
    line-height: 1.6;
}
.footer a { color: #F37021; text-decoration: none; }
.badge {
    display: inline-block;
    background: #fff4ed;
    color: #F37021;
    font-size: 11px;
    font-weight: 700;
    padding: 3px 10px;
    border-radius: 99px;
    border: 1px solid #fed7aa;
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
    <div class="header">
        <div class="header-logo">
            <img src="{{ $logoSrc }}" width="46" height="46" alt="Logo Universitas Diponegoro">
        </div>
        <div class="header-copy">
            <div class="header-title">SIPEER UNDIP</div>
            <div class="header-sub">Sistem Informasi Academic &amp; Employer Peer - Universitas Diponegoro</div>
        </div>
    </div>
    <div class="accent-bar"></div>
    <div class="body-card">
        <div class="badge">Pesan dari SIPEER UNDIP</div>
        <div class="greeting">
            {{ $recipientName ? 'Yth. ' . $recipientName . ',' : 'Yth. Bapak/Ibu,' }}
        </div>
        <div class="email-body">{!! $emailBody !!}</div>
        <hr class="divider">
        <p style="font-size:12px;color:#94a3b8;">
            Email ini dikirim secara otomatis melalui sistem SIPEER UNDIP.<br>
            Mohon tidak membalas email ini langsung.
        </p>
    </div>
    <div class="footer">
        &copy; {{ date('Y') }} SIPEER - Sistem Informasi Academic &amp; Employer Peer<br>
        Universitas Diponegoro &bull; <a href="mailto:{{ $fromAddress }}">{{ $fromAddress }}</a>
    </div>
</div>
</body>
</html>
