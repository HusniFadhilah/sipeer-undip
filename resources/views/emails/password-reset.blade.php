<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Reset Password - SIPEER UNDIP</title>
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
    width: 60px; height: 60px;
    background: #ffffff;
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    padding: 7px;
    flex-shrink: 0;
}
.header-logo img { display: block; width: 100%; height: 100%; object-fit: contain; }
.header-copy { padding-left: 22px; }
.header-title { color: #fff; font-size: 19px; font-weight: 700; line-height: 1.2; }
.header-sub { color: rgba(255,255,255,0.65); font-size: 11px; margin-top: 3px; line-height: 1.4; }
.accent-bar { height: 4px; background: linear-gradient(90deg, #F37021, #c2400a); }
.body-card {
    background: #ffffff;
    padding: 36px 32px 28px;
}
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
    text-transform: uppercase;
    letter-spacing: .5px;
}
.greeting { font-size: 15px; font-weight: 600; color: #1e293b; margin-bottom: 12px; }
.body-text { font-size: 14px; line-height: 1.75; color: #475569; margin-bottom: 28px; }
.btn-reset {
    display: inline-block;
    background: #F37021;
    color: #ffffff !important;
    font-size: 14px;
    font-weight: 700;
    padding: 13px 32px;
    border-radius: 8px;
    text-decoration: none;
    letter-spacing: .3px;
}
.btn-reset:hover { background: #d45f10; }
.btn-wrap { text-align: center; margin: 8px 0 28px; }
.expiry-note {
    background: #fffbeb;
    border: 1px solid #fde68a;
    border-radius: 8px;
    padding: 12px 16px;
    font-size: 13px;
    color: #92400e;
    margin-bottom: 24px;
}
.divider { border: none; border-top: 1px solid #e2e8f0; margin: 24px 0; }
.url-fallback { font-size: 12px; color: #94a3b8; line-height: 1.7; word-break: break-all; }
.url-fallback a { color: #F37021; }
.footer {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-top: none;
    border-radius: 0 0 12px 12px;
    padding: 18px 32px;
    text-align: center;
    font-size: 11px;
    color: #94a3b8;
    line-height: 1.7;
}
.footer a { color: #F37021; text-decoration: none; }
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

    {{-- HEADER --}}
    <div class="header">
        <div class="header-logo">
            <img src="{{ $logoSrc }}" width="46" height="46" alt="Logo Universitas Diponegoro">
        </div>
        <div class="header-copy">
            <div class="header-title">SIPEER UNDIP</div>
            <div class="header-sub">
                Sistem Informasi Academic &amp; Employer Peer<br>
                Universitas Diponegoro
            </div>
        </div>
    </div>
    <div class="accent-bar"></div>

    {{-- BODY --}}
    <div class="body-card">
        <div class="badge">Reset Password</div>

        <div class="greeting">
            {{ $name ? 'Yth. ' . $name . ',' : 'Yth. Pengguna SIPEER,' }}
        </div>

        <div class="body-text">
            Kami menerima permintaan reset password untuk akun SIPEER yang terdaftar
            dengan alamat email <strong>{{ $email }}</strong>.<br><br>
            Klik tombol di bawah ini untuk membuat password baru:
        </div>

        <div class="btn-wrap">
            <a href="{{ $url }}" class="btn-reset">Reset Password</a>
        </div>

        <div class="expiry-note">
            Link reset password ini akan kedaluwarsa dalam <strong>60 menit</strong>.
        </div>

        <div class="body-text" style="margin-bottom:0;">
            Jika Anda tidak merasa meminta reset password, abaikan email ini.
            Password Anda tidak akan berubah.
        </div>

        <hr class="divider">

        <div class="url-fallback">
            Jika tombol di atas tidak berfungsi, salin dan tempel URL berikut ke browser Anda:<br>
            <a href="{{ $url }}">{{ $url }}</a>
        </div>
    </div>

    {{-- FOOTER --}}
    <div class="footer">
        Email ini dikirim secara otomatis oleh sistem SIPEER UNDIP.<br>
        Mohon tidak membalas email ini.<br><br>
        Direktorat Reputasi, Kemitraan, dan Konektivitas Global (DRKKG)<br>
        &copy; {{ date('Y') }} SIPEER - Sistem Informasi Academic &amp; Employer Peer<br>
        Universitas Diponegoro &bull; <a href="mailto:{{ config('mail.from.address') }}">{{ config('mail.from.address') }}</a>
    </div>

</div>
</body>
</html>
