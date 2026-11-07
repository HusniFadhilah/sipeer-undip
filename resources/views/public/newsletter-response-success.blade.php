<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title>{{ __('app.newsletter_response_success_title') }} - SIPEER UNDIP</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; padding: 24px; background: #f1f5f9; color: #1e293b; font-family: Arial, sans-serif; }
        .card { width: min(100%, 560px); margin: 10vh auto; padding: 34px 28px; border: 1px solid #e2e8f0; border-radius: 16px; background: #fff; text-align: center; box-shadow: 0 12px 35px rgba(15,23,42,.08); }
        .mark { display: grid; width: 54px; height: 54px; margin: 0 auto 16px; place-items: center; border-radius: 50%; background: #dcfce7; color: #15803d; font-size: 28px; }
        h1 { margin: 0 0 10px; font-size: 22px; }
        p { color: #64748b; line-height: 1.55; }
        strong { color: #334155; }
    </style>
</head>
<body>
    <main class="card">
        <div class="mark" aria-hidden="true">✓</div>
        <h1>{{ __('app.newsletter_response_success_title') }}</h1>
        <p>{{ __('app.newsletter_response_success_message') }}</p>
        <p><strong>{{ $campaign->subject }}</strong></p>
    </main>
</body>
</html>
