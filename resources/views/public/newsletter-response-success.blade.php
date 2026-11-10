<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title>{{ __('app.newsletter_response_success_title') }} - SIPEER UNDIP</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; padding: 24px; background: #f1f5f9; color: #1e293b; font-family: 'Montserrat', sans-serif; }
        .card { width: min(100%, 560px); margin: 8vh auto; padding: 30px 28px 34px; border: 1px solid #e2e8f0; border-radius: 16px; background: #fff; text-align: center; box-shadow: 0 12px 35px rgba(15,23,42,.08); }
        .brand { display: inline-flex; align-items: center; gap: 11px; margin-bottom: 22px; text-align: left; }
        .logo-wrap { display: grid; width: 48px; height: 48px; place-items: center; overflow: hidden; border-radius: 11px; background: #f8fafc; }
        .logo { display: block; width: 38px; height: 44px; object-fit: contain; }
        .brand-name { display: block; color: #002060; font-size: 15px; font-weight: 800; }
        .brand-description { display: block; margin-top: 3px; color: #64748b; font-size: 10px; }
        .mark { display: grid; width: 54px; height: 54px; margin: 0 auto 16px; place-items: center; border-radius: 50%; background: #dcfce7; color: #15803d; font-size: 28px; }
        h1 { margin: 0 0 10px; font-size: 22px; }
        p { color: #64748b; line-height: 1.55; }
        strong { color: #334155; }
    </style>
</head>
<body>
    <main class="card">
        <div class="brand">
            <span class="logo-wrap"><img class="logo" src="{{ asset('images/logo-undip.png') }}" alt="Logo Universitas Diponegoro" width="38" height="44"></span>
            <span>
                <strong class="brand-name">SIPEER UNDIP</strong>
                <span class="brand-description">Sistem Informasi Academic &amp; Employer Peer</span>
            </span>
        </div>
        <div class="mark" aria-hidden="true">✓</div>
        <h1>{{ __('app.newsletter_response_success_title') }}</h1>
        <p>{{ __('app.newsletter_response_success_message') }}</p>
        <p><strong>{{ $campaign->subject }}</strong></p>
    </main>
</body>
</html>
