<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class ActiveUserMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user() && !$request->user()->is_active) {
            Auth::logout();

            try {
                $request->session()->invalidate();
                $request->session()->regenerateToken();
            } catch (\RuntimeException) {
                // no session in non-web context
            }

            return redirect()->route('login')->withErrors(['email' => __('auth.account_inactive')]);
        }

        return $next($request);
    }
}
