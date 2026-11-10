<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title>{{ __('app.newsletter_response_page_title') }} - SIPEER UNDIP</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; padding: 24px; background: #f1f5f9; color: #1e293b; font-family: 'Montserrat', sans-serif; }
        .card { width: min(100%, 620px); margin: 5vh auto; overflow: hidden; border: 1px solid #e2e8f0; border-radius: 16px; background: #fff; box-shadow: 0 12px 35px rgba(15,23,42,.08); }
        .header { display: flex; align-items: center; gap: 14px; padding: 18px 26px; background: #002060; color: #fff; }
        .logo-wrap { display: grid; width: 52px; height: 52px; flex: 0 0 52px; place-items: center; overflow: hidden; border-radius: 12px; background: #fff; }
        .logo { display: block; width: 42px; height: 48px; object-fit: contain; }
        .brand-name { display: block; font-size: 18px; font-weight: 800; }
        .brand-description { display: block; margin-top: 3px; color: rgba(255,255,255,.78); font-size: 11px; line-height: 1.45; }
        .content { padding: 26px; }
        .subject { margin: 0 0 12px; font-size: 20px; }
        .question { margin: 20px 0 12px; color: #475569; line-height: 1.55; }
        .choice { display: flex; align-items: center; gap: 10px; margin: 9px 0; padding: 12px 14px; border: 1px solid #e2e8f0; border-radius: 9px; cursor: pointer; }
        .choice:has(input:checked) { border-color: #f37021; background: #fff7ed; }
        .message { width: 100%; min-height: 135px; padding: 11px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font: inherit; resize: vertical; }
        .message:focus { border-color: #f37021; outline: 3px solid rgba(243,112,33,.14); }
        .button { display: inline-block; margin-top: 18px; padding: 11px 20px; border: 0; border-radius: 8px; background: #f37021; color: #fff; font-family: inherit; font-size: 15px; font-weight: 700; cursor: pointer; }
        .error { color: #dc2626; font-size: 13px; }
        .muted { margin-top: 22px; color: #94a3b8; font-size: 12px; line-height: 1.5; }
        @media (max-width: 520px) { body { padding: 12px; } .card { margin: 2vh auto; } .header { padding: 16px 20px; } .content { padding: 21px; } }
    </style>
</head>
<body>
    <main class="card">
        <header class="header">
            <span class="logo-wrap"><img class="logo" src="{{ asset('images/logo-undip.png') }}" alt="Logo Universitas Diponegoro" width="42" height="48"></span>
            <span>
                <strong class="brand-name">SIPEER UNDIP</strong>
                <span class="brand-description">Sistem Informasi Academic &amp; Employer Peer</span>
            </span>
        </header>
        <section class="content">
            <h1 class="subject">{{ __('app.newsletter_response_page_title') }}</h1>
            <p>{{ __('app.newsletter_response_for') }}: <strong>{{ $campaign->subject }}</strong></p>

            <form method="POST" action="{{ route('newsletter.response.submit', $recipient->tracking_token) }}">
                @csrf
                <p class="question">{{ $campaign->response_question }}</p>

                @if($choices)
                    @foreach($choices as $value => $label)
                        <label class="choice">
                            <input type="radio" name="response_value" value="{{ $value }}"
                                @checked((string) old('response_value', $recipient->response_value ?: $selectedChoice) === (string) $value)>
                            <span>{{ $label }}</span>
                        </label>
                    @endforeach
                    @error('response_value')<p class="error">{{ $message }}</p>@enderror
                @endif

                <label for="response-message" class="question">
                    {{ $campaign->response_type === 'message' ? __('app.newsletter_response_message') : __('app.newsletter_response_optional_message') }}
                </label>
                <textarea id="response-message" name="response_message" class="message" maxlength="10000"
                    @required($campaign->response_type === 'message')>{{ old('response_message', $recipient->response_message) }}</textarea>
                @error('response_message')<p class="error">{{ $message }}</p>@enderror

                <button class="button" type="submit">{{ __('app.newsletter_response_submit') }}</button>
            </form>
            <p class="muted">{{ __('app.newsletter_response_privacy_note') }}</p>
        </section>
    </main>
</body>
</html>
