<x-guest-layout>

    {{-- Session status (password reset link sent, etc.) --}}
    @if (session('status'))
        <div class="lf-success">{{ session('status') }}</div>
    @endif

    {{-- Validation errors --}}
    @if ($errors->any())
        <div class="lf-error">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        {{-- Email --}}
        <div class="lf-group">
            <label for="email" class="lf-label">{{ __('auth.email') }}</label>
            <div class="lf-input-wrap">
                <input id="email" name="email" type="email" class="lf-input"
                    value="{{ old('email') }}" required autofocus autocomplete="username"
                    placeholder="nama@undip.ac.id">
            </div>
        </div>

        {{-- Password --}}
        <div class="lf-group">
            <label for="password" class="lf-label">{{ __('auth.password') }}</label>
            <div class="lf-input-wrap">
                <input id="password" name="password" type="password" class="lf-input"
                    required autocomplete="current-password" placeholder="••••••••"
                    style="padding-right:42px;">
                <button type="button" class="lf-eye-btn" id="togglePwd" aria-label="{{ __('auth.show_password') }}">
                    <svg id="eyeIcon" width="18" height="18" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                        <circle cx="12" cy="12" r="3"/>
                    </svg>
                </button>
            </div>
        </div>

        {{-- Remember me + Forgot password --}}
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:22px;">
            <div class="lf-remember" style="margin-bottom:0;">
                <input id="remember_me" type="checkbox" name="remember">
                <label for="remember_me">{{ __('auth.remember_me') }}</label>
            </div>
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}"
                   style="font-size:.78rem;color:#F37021;text-decoration:none;font-weight:600;transition:opacity .15s;"
                   onmouseover="this.style.opacity='.7'" onmouseout="this.style.opacity='1'">
                    {{ __('auth.forgot_password') }}
                </a>
            @endif
        </div>

        <button type="submit" class="lf-submit">{{ __('auth.login') }}</button>
    </form>

    <script>
        (function () {
            var btn = document.getElementById('togglePwd');
            var inp = document.getElementById('password');
            var icon = document.getElementById('eyeIcon');
            var eyeOpen  = '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>';
            var eyeClose = '<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/>';
            if (btn) {
                btn.addEventListener('click', function () {
                    var isPass = inp.type === 'password';
                    inp.type = isPass ? 'text' : 'password';
                    icon.innerHTML = isPass ? eyeClose : eyeOpen;
                });
            }
        })();
    </script>

</x-guest-layout>
