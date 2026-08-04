<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ __('auth.login') }} – SIPEER UNDIP</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- Favicon --}}
    <link rel="icon" type="image/x-icon" href="/favicon/favicon.ico">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/favicon/favicon-16x16.png">
    <link rel="apple-touch-icon" sizes="180x180" href="/favicon/apple-touch-icon.png">

    @vite(['resources/css/bootstrap5.scss', 'resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* Viewport lock — no scroll on login */
        html,
        body {
            margin: 0;
            padding: 0;
            width: 100%;
            min-height: 100%;
            overflow-x: hidden;
            overflow-y: auto;
            font-family: 'Montserrat', sans-serif;
        }

        /* Grid 7:5 — fills exact viewport */
        .login-grid {
            display: grid;
            grid-template-columns: 7fr 5fr;
            width: 100%;
            min-height: 100vh;
            overflow: visible;
        }

        /* ── Left panel ── */
        .login-left {
            background:
                linear-gradient(160deg, rgba(243, 112, 33, .84) 0%, rgba(224, 92, 16, .88) 58%, rgba(174, 61, 4, .94) 100%),
                url('/images/profil-universitas-diponegoro.webp') center / cover no-repeat;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 0 56px;
            position: relative;
            min-height: 100vh;
            overflow: visible;
        }

        /* Decorative circles in their own clipped layer so they don't bleed into right panel */
        .login-left-deco {
            position: absolute;
            inset: 0;
            overflow: hidden;
            pointer-events: none;
            z-index: 0;
        }

        .login-left-deco::before {
            content: '';
            position: absolute;
            inset: 0;
            width: auto;
            height: auto;
            border-radius: 0;
            background:
                radial-gradient(circle at 78% 18%, rgba(255, 255, 255, .16), transparent 22%),
                radial-gradient(circle at 24% 82%, rgba(0, 0, 0, .18), transparent 30%),
                linear-gradient(90deg, rgba(0, 0, 0, .18), transparent 44%);
        }

        .login-left-deco::after {
            content: '';
            position: absolute;
            inset: 0;
            width: auto;
            height: auto;
            border-radius: 0;
            background: rgba(243, 112, 33, .18);
            backdrop-filter: saturate(1.1);
        }

        .login-left-inner {
            position: relative;
            z-index: 1;
            text-align: center;
            width: 100%;
            max-width: 620px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 24px 0;
            transform: translateY(38px);
        }

        .login-divider {
            width: 36px;
            height: 3px;
            border-radius: 2px;
            background: rgba(255, 255, 255, .8);
            margin: 0 auto 16px;
        }

        .login-appname {
            color: #fff;
            font-size: 2.35rem;
            font-weight: 800;
            letter-spacing: 0;
            margin: 10px 0 7px;
            line-height: 1;
            text-shadow: 0 2px 8px rgba(0, 0, 0, .2);
        }

        .login-appsub {
            color: rgba(255, 255, 255, .88);
            font-size: 1.03rem;
            margin: 0 0 20px;
            line-height: 1.65;
        }

        .login-uniname {
            color: rgba(255, 255, 255, .7);
            font-size: .72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin: 0 0 36px;
        }

        /* SVG illustration container */
        .login-svg-wrap {
            margin: 0 auto 24px;
            width: min(100%, 430px);
            aspect-ratio: 500/295;
            flex-shrink: 0;
        }

        .login-svg-wrap svg {
            width: 100%;
            height: auto;
            display: block;
        }

        /* Feature list */
        .login-features {
            text-align: left;
            width: fit-content;
            max-width: 100%;
            margin: 2px auto 0;
        }

        .login-feat {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 14px;
        }

        .login-feat-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: rgba(255, 255, 255, .18);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 18px;
        }

        .login-feat-text {
            color: rgba(255, 255, 255, .9);
            font-size: 1.02rem;
            font-weight: 700;
            line-height: 1.35;
        }

        /* ── Right panel ── */
        .login-right {
            background: #f8fafc;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 30px 38px;
            min-height: 100vh;
            overflow-y: auto;
        }

        .login-card {
            width: 100%;
            max-width: 450px;
        }

        .login-card-logo {
            width: 86px;
            height: auto;
            display: block;
            margin: 0 0 18px;
            filter: drop-shadow(0 6px 16px rgba(15, 23, 42, .16));
        }

        .login-card h2 {
            font-size: 1.65rem;
            font-weight: 800;
            color: #0f172a;
            margin: 0 0 7px;
            letter-spacing: -.5px;
        }

        .login-card p.sub {
            color: #64748b;
            font-size: .875rem;
            margin: 0 0 28px;
            line-height: 1.6;
        }

        /* Form inputs */
        .lf-group {
            margin-bottom: 18px;
        }

        .lf-label {
            display: block;
            font-size: .7rem;
            font-weight: 700;
            color: #374151;
            text-transform: uppercase;
            letter-spacing: .6px;
            margin-bottom: 7px;
        }

        .lf-input-wrap {
            position: relative;
        }

        .lf-input {
            width: 100%;
            border: 1.5px solid #e2e8f0;
            border-radius: 10px;
            padding: 12px 14px;
            font-size: .9rem;
            color: #1e293b;
            background: #fff;
            font-family: 'Montserrat', sans-serif;
            outline: none;
            box-sizing: border-box;
            transition: border-color .2s, box-shadow .2s;
        }

        .lf-input:focus {
            border-color: #F37021;
            box-shadow: 0 0 0 3px rgba(243, 112, 33, .13);
        }

        .lf-input::placeholder {
            color: #cbd5e1;
        }

        .lf-eye-btn {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            color: #94a3b8;
            padding: 0;
            line-height: 0;
        }

        .lf-eye-btn:hover {
            color: #64748b;
        }

        .lf-remember {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 22px;
        }

        .lf-remember input {
            accent-color: #F37021;
            width: 15px;
            height: 15px;
            cursor: pointer;
        }

        .lf-remember label {
            color: #64748b;
            font-size: .82rem;
            cursor: pointer;
            user-select: none;
        }

        .lf-submit {
            width: 100%;
            padding: 13px;
            background: linear-gradient(135deg, #F37021, #d45f10);
            color: #fff;
            border: none;
            border-radius: 10px;
            font-size: .9rem;
            font-weight: 700;
            font-family: 'Montserrat', sans-serif;
            cursor: pointer;
            box-shadow: 0 4px 14px rgba(243, 112, 33, .42);
            transition: transform .15s, box-shadow .15s;
        }

        .lf-submit:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(243, 112, 33, .52);
        }

        .lf-submit:active {
            transform: translateY(0);
        }

        .lf-footer {
            margin-top: 28px;
            text-align: center;
            color: #94a3b8;
            font-size: .68rem;
            line-height: 1.7;
        }

        .lf-error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #dc2626;
            border-radius: 8px;
            padding: 10px 14px;
            font-size: .81rem;
            margin-bottom: 16px;
        }

        .lf-success {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            color: #166534;
            border-radius: 8px;
            padding: 10px 14px;
            font-size: .81rem;
            margin-bottom: 16px;
        }

        /* Responsive: stack on small screens */
        @media (max-width: 768px) {

            html,
            body {
                overflow: auto;
            }

            .login-grid {
                grid-template-columns: 1fr;
                height: auto;
            }

            .login-left {
                padding: 48px 32px;
                min-height: 340px;
            }

            .login-left-inner {
                transform: none;
            }

            .login-right {
                padding: 40px 24px;
            }
        }

        @media (max-height: 760px) and (min-width: 769px) {
            .login-left {
                padding: 20px 44px;
            }

            .login-left-inner {
                padding: 12px 0;
                transform: translateY(20px);
            }

            .login-divider {
                margin-bottom: 10px;
            }

            .login-appname {
                font-size: 1.9rem;
                margin-bottom: 5px;
            }

            .login-appsub {
                font-size: .82rem;
                line-height: 1.35;
                margin-bottom: 10px;
            }

            .login-uniname {
                margin-bottom: 14px;
            }

            .login-svg-wrap {
                width: min(100%, 300px);
                margin-bottom: 12px;
            }

            .login-feat {
                gap: 9px;
                margin-bottom: 7px;
            }

            .login-feat-icon {
                width: 30px;
                height: 30px;
                border-radius: 7px;
                font-size: 13px;
            }

            .login-feat-text {
                font-size: .8rem;
            }
        }

    </style>
</head>
<body>
    @php
    $yr = (int) date('Y');
    $academic = \App\Models\PeerRecord::where('peer_type','academic')->where('year',$yr)->count();
    $employer = \App\Models\PeerRecord::where('peer_type','employer')->where('year',$yr)->count();
    $total = $academic + $employer;
    $facCount = \App\Models\Faculty::where('is_active',true)->count();

    // Bar proportions per broad subject (peer records this year)
    $bars = \App\Models\BroadSubject::orderBy('sort_order')
    ->withCount(['specificSubjects as yr_peers' => fn($q) =>
    $q->join('peer_records','specific_subjects.id','=','peer_records.specific_subject_id')
    ->where('peer_records.year', $yr)])
    ->get()
    ->map(fn($b) => ['name' => $b->name, 'n' => $b->yr_peers]);

    $barMax = max($bars->max('n'), 1);
    $barColors = ['url(#gBlue)','url(#gOrg)','url(#gGrn)','url(#gPrp)','#f59e0b'];
    $barLabels = ['Eng','Soc','Med','Art','Sci'];
    @endphp

    <div class="login-grid">

        {{-- ══ LEFT ═══════════════════════════════════════════════ --}}
        <div class="login-left">
            <div class="login-left-deco" aria-hidden="true"></div>
            <div class="login-left-inner">

                {{-- <div class="login-divider"></div> --}}
                <h1 class="login-appname">SIPEER</h1>
                <p class="login-appsub">Sistem Informasi Academic &amp; Employer Peer List UNDIP</p>

                {{-- ── 3D Modern Illustration ─────────────────────── --}}
                <style>
                    /* ── SVG Animations ─────────────────────────────── */
                    /* ── Keyframes ─────────────────────────────────── */
                    @keyframes floatA {

                        0%,
                        100% {
                            transform: translateY(0)
                        }

                        50% {
                            transform: translateY(-11px)
                        }
                    }

                    @keyframes floatB {

                        0%,
                        100% {
                            transform: translateY(0)
                        }

                        50% {
                            transform: translateY(-9px)
                        }
                    }

                    @keyframes floatC {

                        0%,
                        100% {
                            transform: translateY(0)
                        }

                        50% {
                            transform: translateY(-6px)
                        }
                    }

                    @keyframes growBar {
                        from {
                            transform: scaleY(0)
                        }

                        to {
                            transform: scaleY(1)
                        }
                    }

                    @keyframes scaleXIn {
                        from {
                            transform: scaleX(0)
                        }

                        to {
                            transform: scaleX(1)
                        }
                    }

                    @keyframes enterCard {
                        from {
                            opacity: 0;
                            transform: translateY(22px) scale(.9);
                        }

                        to {
                            opacity: 1;
                            transform: translateY(0) scale(1);
                        }
                    }

                    @keyframes enterBadge {
                        0% {
                            opacity: 0;
                            transform: scale(.45) translateY(-10px);
                        }

                        65% {
                            transform: scale(1.1) translateY(0);
                        }

                        100% {
                            opacity: 1;
                            transform: scale(1) translateY(0);
                        }
                    }

                    @keyframes sparkle {

                        0%,
                        100% {
                            opacity: .9;
                            transform: scale(1) rotate(0deg);
                        }

                        50% {
                            opacity: .15;
                            transform: scale(.42) rotate(38deg);
                        }
                    }

                    @keyframes sparkleFast {

                        0%,
                        100% {
                            opacity: .65;
                            transform: scale(1);
                        }

                        50% {
                            opacity: .08;
                            transform: scale(.42);
                        }
                    }

                    @keyframes livePulse {
                        0% {
                            opacity: .75;
                            transform: scale(1);
                        }

                        100% {
                            opacity: 0;
                            transform: scale(2.8);
                        }
                    }

                    @keyframes connDash {
                        to {
                            stroke-dashoffset: -28;
                        }
                    }

                    /* ── Float ──────────────────────────────────────── */
                    .ani-float-a {
                        animation: floatA 4.5s ease-in-out infinite;
                    }

                    .ani-float-b {
                        animation: floatB 4.5s ease-in-out infinite 1.8s;
                    }

                    .ani-float-c {
                        animation: floatC 6s ease-in-out infinite 0.6s;
                    }

                    /* ── Card entrance ──────────────────────────────── */
                    .ani-card-in {
                        animation: enterCard .9s cubic-bezier(.34, 1.56, .64, 1) both 0s;
                    }

                    .ani-card-in-l {
                        animation: enterCard .9s cubic-bezier(.34, 1.56, .64, 1) both .22s;
                    }

                    .ani-card-in-r {
                        animation: enterCard .9s cubic-bezier(.34, 1.56, .64, 1) both .38s;
                    }

                    /* ── Badge entrance ─────────────────────────────── */
                    .ani-badge-top {
                        animation: enterBadge .75s cubic-bezier(.34, 1.56, .64, 1) both .65s;
                    }

                    .ani-badge-bl {
                        animation: enterBadge .75s cubic-bezier(.34, 1.56, .64, 1) both .88s;
                    }

                    .ani-badge-br {
                        animation: enterBadge .75s cubic-bezier(.34, 1.56, .64, 1) both 1.04s;
                    }

                    /* ── Bar grow (bottom anchor) ────────────────────── */
                    .ani-bar-1 {
                        transform-origin: 50% 100%;
                        transform-box: fill-box;
                        animation: growBar 1.1s cubic-bezier(.34, 1.56, .64, 1) both .35s;
                    }

                    .ani-bar-2 {
                        transform-origin: 50% 100%;
                        transform-box: fill-box;
                        animation: growBar 1.1s cubic-bezier(.34, 1.56, .64, 1) both .5s;
                    }

                    .ani-bar-3 {
                        transform-origin: 50% 100%;
                        transform-box: fill-box;
                        animation: growBar 1.1s cubic-bezier(.34, 1.56, .64, 1) both .65s;
                    }

                    .ani-bar-4 {
                        transform-origin: 50% 100%;
                        transform-box: fill-box;
                        animation: growBar 1.1s cubic-bezier(.34, 1.56, .64, 1) both .8s;
                    }

                    .ani-bar-5 {
                        transform-origin: 50% 100%;
                        transform-box: fill-box;
                        animation: growBar 1.1s cubic-bezier(.34, 1.56, .64, 1) both .95s;
                    }

                    /* ── Progress bar fill (left anchor) ───────────── */
                    .ani-prog-a {
                        transform-origin: 0 50%;
                        transform-box: fill-box;
                        animation: scaleXIn .85s ease both 1.1s;
                    }

                    .ani-prog-e {
                        transform-origin: 0 50%;
                        transform-box: fill-box;
                        animation: scaleXIn .85s ease both 1.25s;
                    }

                    .ani-prog-f {
                        transform-origin: 0 50%;
                        transform-box: fill-box;
                        animation: scaleXIn .85s ease both 1.4s;
                    }

                    /* ── Sparkles ───────────────────────────────────── */
                    .ani-star-1 {
                        animation: sparkle 3.2s ease-in-out infinite;
                    }

                    .ani-star-2 {
                        animation: sparkle 3.2s ease-in-out infinite 1.1s;
                    }

                    .ani-star-3 {
                        animation: sparkleFast 2.4s ease-in-out infinite 0.4s;
                    }

                    .ani-star-4 {
                        animation: sparkleFast 2.4s ease-in-out infinite 1.7s;
                    }

                    /* ── Live-dot ring ──────────────────────────────── */
                    .ani-live-ring {
                        transform-origin: 50% 50%;
                        transform-box: fill-box;
                        animation: livePulse 2.2s ease-out infinite;
                    }

                    /* ── Connector dash march ───────────────────────── */
                    .ani-conn {
                        stroke-dasharray: 4 6;
                        animation: connDash 1.4s linear infinite;
                    }

                </style>

                <div class="login-svg-wrap">
                    {{-- viewBox: -60 -20 500 295 — side cards spread out, no heavy overlap --}}
                    <svg viewBox="-60 -20 500 295" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <filter id="fL" x="-25%" y="-25%" width="150%" height="150%">
                                <feDropShadow dx="0" dy="10" stdDeviation="16" flood-color="rgba(0,0,0,.26)" />
                            </filter>
                            <filter id="fS" x="-28%" y="-28%" width="156%" height="156%">
                                <feDropShadow dx="0" dy="6" stdDeviation="9" flood-color="rgba(0,0,0,.20)" />
                            </filter>
                            <filter id="fB" x="-40%" y="-40%" width="180%" height="180%">
                                <feDropShadow dx="0" dy="4" stdDeviation="5" flood-color="rgba(0,0,0,.18)" />
                            </filter>
                            <filter id="fG" x="-20%" y="-20%" width="140%" height="140%">
                                <feGaussianBlur stdDeviation="8" />
                            </filter>
                            <linearGradient id="gCard" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0%" stop-color="#ffffff" />
                                <stop offset="100%" stop-color="#f1f5ff" />
                            </linearGradient>
                            <linearGradient id="gHdr" x1="0" y1="0" x2="1" y2="0">
                                <stop offset="0%" stop-color="#0f172a" />
                                <stop offset="100%" stop-color="#1e3a8a" />
                            </linearGradient>
                            <linearGradient id="gBlue" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0%" stop-color="#60a5fa" />
                                <stop offset="100%" stop-color="#2563eb" />
                            </linearGradient>
                            <linearGradient id="gOrg" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0%" stop-color="#fb923c" />
                                <stop offset="100%" stop-color="#ea580c" />
                            </linearGradient>
                            <linearGradient id="gGrn" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0%" stop-color="#34d399" />
                                <stop offset="100%" stop-color="#059669" />
                            </linearGradient>
                            <linearGradient id="gPrp" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0%" stop-color="#a78bfa" />
                                <stop offset="100%" stop-color="#7c3aed" />
                            </linearGradient>
                        </defs>

                        {{-- Ambient ground shadow --}}
                        <ellipse cx="190" cy="228" rx="130" ry="12" fill="rgba(0,0,0,.14)" filter="url(#fG)" />

                        {{-- Background decorative rings --}}
                        <circle cx="190" cy="128" r="205" stroke="rgba(255,255,255,.07)" stroke-width="1.5" fill="none" stroke-dasharray="5 12" />
                        <circle cx="190" cy="128" r="168" stroke="rgba(255,255,255,.05)" stroke-width="1" fill="none" />

                        {{-- ── Connector lines (marching dash) ── --}}
                        <line x1="80" y1="100" x2="70" y2="112" stroke="rgba(255,255,255,.22)" stroke-width="1.5" stroke-linecap="round" class="ani-conn" />
                        <line x1="310" y1="112" x2="393" y2="100" stroke="rgba(255,255,255,.22)" stroke-width="1.5" stroke-linecap="round" class="ani-conn" />

                        {{-- ── LEFT CARD (Academic) — translate(8,60) rotate(-7,52,42) ── --}}
                        <g transform="translate(-22,62) rotate(-7,52,42)" filter="url(#fS)" class="ani-card-in-l">
                            <g class="ani-float-a">
                                <rect width="105" height="85" rx="13" fill="url(#gCard)" />
                                <rect width="105" height="5" rx="13" fill="url(#gBlue)" />
                                <rect width="105" height="2.5" y="2.5" fill="url(#gBlue)" />
                                <circle cx="26" cy="36" r="17" fill="#eff6ff" />
                                <circle cx="26" cy="31" r="8" fill="url(#gBlue)" />
                                <ellipse cx="26" cy="47" rx="11" ry="6" fill="url(#gBlue)" opacity=".65" />
                                <rect x="50" y="20" width="48" height="7" rx="3.5" fill="#1e293b" />
                                <rect x="50" y="31" width="36" height="4.5" rx="2.2" fill="#94a3b8" />
                                <rect x="50" y="39" width="30" height="4" rx="2" fill="#cbd5e1" />
                                <rect x="50" y="47" width="40" height="4" rx="2" fill="#e2e8f0" />
                                <rect x="8" y="64" width="44" height="14" rx="7" fill="#eff6ff" />
                                <text x="30" y="75" text-anchor="middle" fill="#2563eb" font-size="6.5" font-weight="700" font-family="Montserrat,sans-serif">Academic</text>
                                <rect x="58" y="64" width="38" height="14" rx="7" fill="#f1f5f9" />
                                <text x="77" y="75" text-anchor="middle" fill="#64748b" font-size="6.5" font-family="Montserrat,sans-serif">{{ $yr }}</text>
                            </g>
                        </g>

                        {{-- ── RIGHT CARD (Employer) — translate(247,60) rotate(7,52,42) ── --}}
                        <g transform="translate(290,62) rotate(7,52,42)" filter="url(#fS)" class="ani-card-in-r">
                            <g class="ani-float-b">
                                <rect width="105" height="85" rx="13" fill="url(#gCard)" />
                                <rect width="105" height="5" rx="13" fill="url(#gOrg)" />
                                <rect width="105" height="2.5" y="2.5" fill="url(#gOrg)" />
                                <rect x="7" y="13" width="30" height="44" rx="5" fill="#fff4ec" />
                                <rect x="11" y="17" width="6" height="6" rx="1.5" fill="url(#gOrg)" />
                                <rect x="20" y="17" width="6" height="6" rx="1.5" fill="url(#gOrg)" />
                                <rect x="29" y="17" width="6" height="6" rx="1.5" fill="url(#gOrg)" opacity=".5" />
                                <rect x="11" y="27" width="6" height="6" rx="1.5" fill="url(#gOrg)" />
                                <rect x="20" y="27" width="6" height="6" rx="1.5" fill="url(#gOrg)" opacity=".7" />
                                <rect x="15" y="38" width="6" height="19" rx="1.5" fill="url(#gOrg)" />
                                <rect x="43" y="18" width="56" height="7" rx="3.5" fill="#1e293b" />
                                <rect x="43" y="29" width="42" height="4.5" rx="2.2" fill="#94a3b8" />
                                <rect x="43" y="37" width="34" height="4" rx="2" fill="#cbd5e1" />
                                <rect x="43" y="45" width="46" height="4" rx="2" fill="#e2e8f0" />
                                <rect x="8" y="64" width="44" height="14" rx="7" fill="#fff4ec" />
                                <text x="30" y="75" text-anchor="middle" fill="#ea580c" font-size="6.5" font-weight="700" font-family="Montserrat,sans-serif">Employer</text>
                                <rect x="58" y="64" width="38" height="14" rx="7" fill="#f1f5f9" />
                                <text x="77" y="75" text-anchor="middle" fill="#64748b" font-size="6.5" font-family="Montserrat,sans-serif">{{ $yr }}</text>
                            </g>
                        </g>

                        {{-- ── CENTER CARD (Dashboard) ── --}}
                        <g transform="translate(70,20)" filter="url(#fL)" class="ani-card-in">
                            <g class="ani-float-c">
                                <rect width="240" height="172" rx="18" fill="url(#gCard)" />
                                {{-- Header --}}
                                <rect width="240" height="46" rx="18" fill="url(#gHdr)" />
                                <rect width="240" height="22" y="24" fill="url(#gHdr)" />
                                {{-- Logo --}}
                                <circle cx="24" cy="23" r="13" fill="rgba(255,255,255,.12)" />
                                <circle cx="24" cy="23" r="9" fill="rgba(243,112,33,.9)" />
                                <text x="24" y="27" text-anchor="middle" fill="#fff" font-size="9" font-weight="800" font-family="Montserrat,sans-serif">S</text>
                                {{-- Title --}}
                                <text x="44" y="18" fill="#fff" font-size="11" font-weight="700" font-family="Montserrat,sans-serif">SIPEER</text>
                                <text x="44" y="32" fill="rgba(255,255,255,.48)" font-size="7" font-family="Montserrat,sans-serif">Universitas Diponegoro · {{ $yr }}</text>
                                {{-- Live indicator --}}
                                <circle cx="224" cy="23" r="7" fill="rgba(74,222,128,.15)" class="ani-live-ring" />
                                <circle cx="224" cy="23" r="3.5" fill="#4ade80" />
                                {{-- Menu dots --}}
                                <circle cx="206" cy="14" r="2.5" fill="rgba(255,255,255,.28)" />
                                <circle cx="214" cy="14" r="2.5" fill="rgba(255,255,255,.28)" />
                                <circle cx="222" cy="14" r="2.5" fill="rgba(255,255,255,.28)" />

                                {{-- Tile 1: Academic --}}
                                <rect x="12" y="56" width="64" height="46" rx="10" fill="#eff6ff" />
                                <circle cx="24" cy="70" r="7" fill="url(#gBlue)" />
                                <text x="24" y="74" text-anchor="middle" fill="#fff" font-size="7" font-weight="800" font-family="Montserrat,sans-serif">A</text>
                                <text x="52" y="70" text-anchor="middle" fill="#1d4ed8" font-size="{{ $academic > 99 ? 12 : 17 }}" font-weight="800" font-family="Montserrat,sans-serif">{{ $academic }}</text>
                                <text x="52" y="81" text-anchor="middle" fill="#64748b" font-size="6.5" font-family="Montserrat,sans-serif">Academic</text>
                                <rect x="12" y="96" width="64" height="3.5" rx="1.75" fill="#dbeafe" />
                                @php $aW = $total > 0 ? max(2, round($academic/$total*64)) : 2; @endphp
                                <rect x="12" y="96" width="{{ $aW }}" height="3.5" rx="1.75" fill="url(#gBlue)" class="ani-prog-a" />

                                {{-- Tile 2: Employer --}}
                                <rect x="88" y="56" width="64" height="46" rx="10" fill="#fff4ec" />
                                <circle cx="100" cy="70" r="7" fill="url(#gOrg)" />
                                <text x="100" y="74" text-anchor="middle" fill="#fff" font-size="7" font-weight="800" font-family="Montserrat,sans-serif">E</text>
                                <text x="128" y="70" text-anchor="middle" fill="#c2410c" font-size="{{ $employer > 99 ? 12 : 17 }}" font-weight="800" font-family="Montserrat,sans-serif">{{ $employer }}</text>
                                <text x="128" y="81" text-anchor="middle" fill="#64748b" font-size="6.5" font-family="Montserrat,sans-serif">Employer</text>
                                <rect x="88" y="96" width="64" height="3.5" rx="1.75" fill="#fed7aa" />
                                @php $eW = $total > 0 ? max(2, round($employer/$total*64)) : 2; @endphp
                                <rect x="88" y="96" width="{{ $eW }}" height="3.5" rx="1.75" fill="url(#gOrg)" class="ani-prog-e" />

                                {{-- Tile 3: Faculties --}}
                                <rect x="164" y="56" width="64" height="46" rx="10" fill="#f0fdf4" />
                                <circle cx="176" cy="70" r="7" fill="url(#gGrn)" />
                                <text x="176" y="74" text-anchor="middle" fill="#fff" font-size="7" font-weight="800" font-family="Montserrat,sans-serif">F</text>
                                <text x="196" y="70" text-anchor="middle" fill="#15803d" font-size="{{ $facCount > 99 ? 12 : 17 }}" font-weight="800" font-family="Montserrat,sans-serif">{{ $facCount }}</text>
                                <text x="196" y="81" text-anchor="middle" fill="#64748b" font-size="6.5" font-family="Montserrat,sans-serif">Faculties</text>
                                <rect x="164" y="96" width="64" height="3.5" rx="1.75" fill="#bbf7d0" />
                                <rect x="164" y="96" width="64" height="3.5" rx="1.75" fill="url(#gGrn)" class="ani-prog-f" />

                                {{-- Bar chart --}}
                                <text x="12" y="118" fill="#94a3b8" font-size="6.5" font-weight="600" font-family="Montserrat,sans-serif">Broad Subject {{ $yr }}</text>
                                @php
                                $bxPos = [12, 58, 104, 150, 196];
                                $bClrs = ['url(#gBlue)','url(#gOrg)','url(#gGrn)','url(#gPrp)','#f59e0b'];
                                $bLbls = ['Eng','Soc','Med','Art','Sci'];
                                @endphp
                                @foreach($bars->take(5) as $bi => $bar)
                                @php
                                $bx = $bxPos[$bi] ?? ($bi*46+12);
                                $bh = $bar['n'] > 0 ? max(6, round($bar['n']/$barMax*32)) : 6;
                                $by = 162 - $bh;
                                $bc = $bClrs[$bi] ?? 'url(#gBlue)';
                                $bl = $bLbls[$bi] ?? substr($bar['name'],0,3);
                                $ac = 'ani-bar-'.($bi+1);
                                @endphp
                                <rect x="{{ $bx }}" y="128" width="38" height="34" rx="5" fill="#f8fafc" />
                                <rect x="{{ $bx }}" y="{{ $by }}" width="38" height="{{ $bh }}" rx="4" fill="{{ $bc }}" class="{{ $ac }}" />
                                @if($bar['n'] > 0)
                                <text x="{{ $bx+19 }}" y="{{ $by-2 }}" text-anchor="middle" fill="rgba(255,255,255,.92)" font-size="5" font-weight="700" font-family="Montserrat,sans-serif">{{ $bar['n'] }}</text>
                                @endif
                                <text x="{{ $bx+19 }}" y="170" text-anchor="middle" fill="#94a3b8" font-size="6" font-family="Montserrat,sans-serif">{{ $bl }}</text>
                                @endforeach
                            </g>
                        </g>

                        {{-- ── BADGES ── --}}
                        {{-- Top: Total Peers --}}
                        <g transform="translate(105,-8)" filter="url(#fB)" class="ani-badge-top">
                            <rect width="150" height="28" rx="14" fill="#0f172a" />
                            <circle cx="14" cy="14" r="9" fill="url(#gOrg)" />
                            <text x="14" y="18.5" text-anchor="middle" fill="#fff" font-size="8" font-weight="800" font-family="Montserrat,sans-serif">{{ $total }}</text>
                            <text x="88" y="18" text-anchor="middle" fill="#fff" font-size="8.5" font-weight="600" font-family="Montserrat,sans-serif">Total Peers {{ $yr }}</text>
                        </g>
                        {{-- Bottom-left: Academic --}}
                        <g transform="translate(-8,214)" filter="url(#fB)" class="ani-badge-bl">
                            <rect width="96" height="26" rx="13" fill="rgba(255,255,255,.92)" />
                            <circle cx="13" cy="13" r="7.5" fill="url(#gBlue)" />
                            <text x="13" y="17.5" text-anchor="middle" fill="#fff" font-size="7" font-weight="800" font-family="Montserrat,sans-serif">A</text>
                            <text x="57" y="17" text-anchor="middle" fill="#1d4ed8" font-size="7.5" font-weight="700" font-family="Montserrat,sans-serif">{{ $academic }} Academic</text>
                        </g>
                        {{-- Bottom-right: Employer --}}
                        <g transform="translate(290,214)" filter="url(#fB)" class="ani-badge-br">
                            <rect width="96" height="26" rx="13" fill="rgba(255,255,255,.92)" />
                            <circle cx="13" cy="13" r="7.5" fill="url(#gOrg)" />
                            <text x="13" y="17.5" text-anchor="middle" fill="#fff" font-size="7" font-weight="800" font-family="Montserrat,sans-serif">E</text>
                            <text x="57" y="17" text-anchor="middle" fill="#c2410c" font-size="7.5" font-weight="700" font-family="Montserrat,sans-serif">{{ $employer }} Employer</text>
                        </g>

                        {{-- ── SPARKLES ── --}}
                        <g transform="translate(-38,28)" class="ani-star-1">
                            <line x1="0" y1="-10" x2="0" y2="10" stroke="#fff" stroke-width="2.1" stroke-linecap="round" />
                            <line x1="-10" y1="0" x2="10" y2="0" stroke="#fff" stroke-width="2.1" stroke-linecap="round" />
                            <line x1="-7" y1="-7" x2="7" y2="7" stroke="#fff" stroke-width="1.2" stroke-linecap="round" />
                            <line x1="7" y1="-7" x2="-7" y2="7" stroke="#fff" stroke-width="1.2" stroke-linecap="round" />
                        </g>
                        <g transform="translate(408,38)" class="ani-star-2">
                            <line x1="0" y1="-8" x2="0" y2="8" stroke="#fff" stroke-width="1.8" stroke-linecap="round" />
                            <line x1="-8" y1="0" x2="8" y2="0" stroke="#fff" stroke-width="1.8" stroke-linecap="round" />
                            <line x1="-5" y1="-5" x2="5" y2="5" stroke="#fff" stroke-width="1.1" stroke-linecap="round" />
                            <line x1="5" y1="-5" x2="-5" y2="5" stroke="#fff" stroke-width="1.1" stroke-linecap="round" />
                        </g>
                        <g transform="translate(8,180)" class="ani-star-3">
                            <line x1="0" y1="-6" x2="0" y2="6" stroke="#fff" stroke-width="1.5" stroke-linecap="round" />
                            <line x1="-6" y1="0" x2="6" y2="0" stroke="#fff" stroke-width="1.5" stroke-linecap="round" />
                        </g>
                        <g transform="translate(416,170)" class="ani-star-4">
                            <line x1="0" y1="-6" x2="0" y2="6" stroke="#fff" stroke-width="1.5" stroke-linecap="round" />
                            <line x1="-6" y1="0" x2="6" y2="0" stroke="#fff" stroke-width="1.5" stroke-linecap="round" />
                        </g>

                        {{-- Dot clusters --}}
                        <circle cx="409" cy="118" r="5" fill="rgba(255,255,255,.30)" class="ani-star-3" />
                        <circle cx="421" cy="132" r="3.5" fill="rgba(255,255,255,.20)" />
                        <circle cx="407" cy="143" r="2.5" fill="rgba(255,255,255,.14)" />
                        <circle cx="-32" cy="118" r="4.5" fill="rgba(255,255,255,.26)" class="ani-star-4" />
                        <circle cx="-43" cy="132" r="3" fill="rgba(255,255,255,.16)" />
                        <circle cx="-30" cy="144" r="2" fill="rgba(255,255,255,.11)" />
                    </svg>
                </div>

                {{-- Feature list --}}
                <div class="login-features">
                    @foreach([
                    ['📚', __('auth.feature_academic')],
                    ['🏢', __('auth.feature_employer')],
                    ['📊', __('auth.feature_dashboard')],
                    ['📤', __('auth.feature_upload')],
                    ] as [$icon, $text])
                    <div class="login-feat">
                        <div class="login-feat-icon">{!! $icon !!}</div>
                        <span class="login-feat-text">{!! $text !!}</span>
                    </div>
                    @endforeach
                </div>

            </div>
        </div>

        {{-- ══ RIGHT ═══════════════════════════════════════════════ --}}
        <div class="login-right">
            <div class="login-card">
                {{-- <img src="/images/logo-undip.png" alt="Logo UNDIP" class="login-card-logo" onerror="this.src='/images/logo-undip.svg'"> --}}
                <h2>{{ __('auth.welcome') }}</h2>
                <p class="sub">{{ __('auth.login_subtitle') }}</p>
                {{ $slot }}
                <p class="lf-footer">
                    &copy; {{ $yr }} SIPEER Universitas Diponegoro<br>
                    Direktorat Reputasi, Kemitraan, dan Konektivitas Global (DRKKG)
                </p>
            </div>
        </div>

    </div>
</body>
</html>
