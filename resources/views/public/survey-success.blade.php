<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
@php
    $isSelf     = (bool) session('survey_is_self');
    $isEmployer = session('survey_peer_type') === 'employer';
    $suffix     = ($isEmployer ? '_employer' : '') . ($isSelf ? '_self' : '');
    $successTitle   = __('survey.success_title' . ($isSelf ? '_self' : ''));
    $successMessage = __('survey.success_message' . $suffix);
    $successStep3   = __('survey.success_step_3' . ($isEmployer ? '_employer' : ''));
    $btnSubmitAnother = __('survey.btn_submit_another' . ($isSelf ? '_self' : ''));
@endphp
<title>{{ $successTitle }} – SIPEER UNDIP</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800&display=swap" rel="stylesheet">
@vite(['resources/css/bootstrap5.scss', 'resources/css/app.css', 'resources/js/app.js'])
<style>
*, *::before, *::after { box-sizing: border-box; font-family: 'Montserrat', sans-serif; }
body { margin: 0; padding: 0; background: #f0f4f8; min-height: 100vh; display: flex; flex-direction: column; align-items: center; justify-content: center; }
.pub-lang-switcher { display:flex; align-items:center; justify-content:center; gap:4px; margin-bottom:16px; }
.pub-lang-btn {
    display:inline-flex; align-items:center; justify-content:center;
    padding:3px 9px; border-radius:5px; font-size:.72rem; font-weight:700;
    text-decoration:none; border:1.5px solid #d1d5db;
    color:#64748b; background:transparent; transition:all .15s;
}
.pub-lang-btn:hover { border-color:#F37021; color:#F37021; }
.pub-lang-btn.active { background:#F37021; color:#fff; border-color:#F37021; }
</style>
</head>
<body>
<div style="max-width:480px;width:100%;padding:24px 16px;text-align:center;">

    <div class="pub-lang-switcher">
        <a href="{{ route('locale.switch', 'id') }}"
           class="pub-lang-btn {{ app()->getLocale() === 'id' ? 'active' : '' }}">ID</a>
        <a href="{{ route('locale.switch', 'en') }}"
           class="pub-lang-btn {{ app()->getLocale() === 'en' ? 'active' : '' }}">EN</a>
    </div>

    <div style="background:#fff;border-radius:16px;border:1px solid #e2e8f0;padding:40px 32px;box-shadow:0 4px 20px rgba(0,0,0,.07);">

        <div style="width:72px;height:72px;border-radius:50%;background:#dcfce7;display:flex;align-items:center;justify-content:center;margin:0 auto 20px;">
            <svg width="36" height="36" fill="none" stroke="#16a34a" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
            </svg>
        </div>

        <h1 style="font-size:1.4rem;font-weight:800;color:#1e293b;margin:0 0 10px;letter-spacing:-0.5px;">{{ $successTitle }}</h1>
        <p style="font-size:.875rem;color:#64748b;line-height:1.7;margin:0 0 24px;">
            {!! $successMessage !!}
        </p>

        <div style="background:#f8fafc;border-radius:8px;padding:14px 16px;font-size:.8rem;color:#475569;text-align:left;margin-bottom:24px;border:1px solid #e2e8f0;">
            <p style="margin:0 0 6px;font-weight:600;color:#1e293b;">{{ __('survey.success_next_title') }}</p>
            <ol style="margin:0;padding-left:18px;line-height:1.8;">
                <li>{{ __('survey.success_step_1') }}</li>
                <li>{{ __('survey.success_step_2') }}</li>
                <li>{{ $successStep3 }}</li>
            </ol>
        </div>

        @if(session('survey_token'))
        <a href="{{ route('public.survey.show', session('survey_token')) }}"
           style="display:inline-flex;align-items:center;gap:8px;background:#F37021;color:#fff;text-decoration:none;border-radius:8px;padding:10px 22px;font-size:.85rem;font-weight:700;box-shadow:0 2px 8px rgba(243,112,33,.3);">
            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            {{ $btnSubmitAnother }}
        </a>
        @endif
    </div>

    <p style="color:#94a3b8;font-size:.7rem;margin-top:24px;line-height:1.6;">
        {{ __('survey.footer', ['year' => date('Y')]) }}
    </p>
</div>
</body>
</html>
