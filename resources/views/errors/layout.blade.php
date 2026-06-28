<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('code') — @yield('title') | SIPEER UNDIP</title>

    <link rel="icon" type="image/x-icon" href="/favicon/favicon.ico">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon/favicon-32x32.png">
    <link rel="apple-touch-icon" sizes="180x180" href="/favicon/apple-touch-icon.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Montserrat', sans-serif;
            background: #f8fafc;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 32px 20px;
        }

        /* Decorative background blobs */
        body::before {
            content: '';
            position: fixed;
            top: -180px;
            right: -180px;
            width: 480px;
            height: 480px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(243, 112, 33, .10) 0%, transparent 70%);
            pointer-events: none;
        }

        body::after {
            content: '';
            position: fixed;
            bottom: -160px;
            left: -160px;
            width: 400px;
            height: 400px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(243, 112, 33, .07) 0%, transparent 70%);
            pointer-events: none;
        }

        .error-container {
            position: relative;
            z-index: 1;
            max-width: 500px;
            width: 100%;
            text-align: center;
        }

        /* Logo row */
        .error-logo {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-bottom: 28px;
            text-decoration: none;
        }

        .error-logo img {
            width: 44px;
            height: auto;
        }

        .error-logo-text {
            display: flex;
            flex-direction: column;
            text-align: left;
            line-height: 1.1;
        }

        .error-logo-text span:first-child {
            font-size: 1.15rem;
            font-weight: 800;
            color: #0f172a;
            letter-spacing: -0.5px;
        }

        .error-logo-text span:last-child {
            font-size: 0.6rem;
            font-weight: 600;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 1.2px;
        }

        /* Big error code */
        .error-code {
            font-size: 5.5rem;
            font-weight: 800;
            line-height: 1;
            background: linear-gradient(135deg, #F37021 0%, #d45f10 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 0;
            letter-spacing: -4px;
            filter: drop-shadow(0 4px 24px rgba(243, 112, 33, .25));
        }

        /* Floating illustration */
        .error-illustration {
            margin: 12px 0 20px;
        }

        .error-illustration img {
            width: min(100%, 260px);
            height: auto;
            animation: float 3.6s ease-in-out infinite;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-12px);
            }
        }

        /* Divider line */
        .error-divider {
            width: 40px;
            height: 3px;
            border-radius: 2px;
            background: linear-gradient(90deg, #F37021, #d45f10);
            margin: 0 auto 14px;
        }

        .error-title {
            font-size: 1.45rem;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 10px;
            letter-spacing: -0.3px;
        }

        .error-message {
            font-size: 0.875rem;
            color: #64748b;
            line-height: 1.7;
            margin-bottom: 28px;
        }

        /* Action buttons */
        .error-actions {
            display: flex;
            gap: 10px;
            justify-content: center;
            flex-wrap: wrap;
            margin-bottom: 28px;
        }

        .btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 11px 22px;
            background: linear-gradient(135deg, #F37021, #d45f10);
            color: #fff;
            border: none;
            border-radius: 10px;
            font-size: 0.84rem;
            font-weight: 700;
            font-family: 'Montserrat', sans-serif;
            text-decoration: none;
            cursor: pointer;
            box-shadow: 0 4px 14px rgba(243, 112, 33, .38);
            transition: transform .15s, box-shadow .15s;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(243, 112, 33, .48);
        }

        .btn-primary:active {
            transform: translateY(0);
        }

        .btn-secondary {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 11px 22px;
            background: #fff;
            color: #374151;
            border: 1.5px solid #e2e8f0;
            border-radius: 10px;
            font-size: 0.84rem;
            font-weight: 600;
            font-family: 'Montserrat', sans-serif;
            text-decoration: none;
            cursor: pointer;
            transition: border-color .15s, background .15s, transform .15s;
        }

        .btn-secondary:hover {
            border-color: #F37021;
            color: #F37021;
            background: #fff8f5;
            transform: translateY(-2px);
        }

        .btn-secondary:active {
            transform: translateY(0);
        }

        /* Meta line */
        .error-meta {
            font-size: 0.76rem;
            color: #94a3b8;
            line-height: 1.8;
        }

        .error-meta a {
            color: #F37021;
            text-decoration: none;
            font-weight: 600;
        }

        .error-meta a:hover {
            text-decoration: underline;
        }

        @media (max-width: 480px) {
            .error-code {
                font-size: 4rem;
                letter-spacing: -2px;
            }

            .error-title {
                font-size: 1.2rem;
            }

            .btn-primary,
            .btn-secondary {
                width: 100%;
                justify-content: center;
            }
        }

    </style>

    @stack('styles')
</head>
<body>
    <div class="error-container">

        {{-- Logo --}}
        <a href="{{ url('/') }}" class="error-logo">
            <img src="/images/logo-undip.png" alt="Logo UNDIP" onerror="this.style.display='none'">
            <div class="error-logo-text">
                <span>SIPEER</span>
                <span>Universitas Diponegoro</span>
            </div>
        </a>

        {{-- Code --}}
        <div class="error-code">@yield('code')</div>

        {{-- Illustration --}}
        <div class="error-illustration">
            <img src="@yield('illustration')" alt="Error @yield('code')">
        </div>

        {{-- Divider --}}
        <div class="error-divider"></div>

        {{-- Title --}}
        <h1 class="error-title">@yield('title')</h1>

        {{-- Message --}}
        <p class="error-message">@yield('message')</p>

        {{-- Buttons --}}
        <div class="error-actions">
            @yield('actions')
        </div>

        {{-- Footer meta --}}
        <div class="error-meta">
            @yield('meta', __('app.error_contact'))
            <a href="mailto:global@live.undip.ac.id">global@live.undip.ac.id</a>
        </div>

    </div>
    @stack('scripts')
</body>
</html>
