<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Exceptions\PostTooLargeException;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->web(append: [
            \App\Http\Middleware\SetLocale::class,
            \App\Http\Middleware\ActiveUserMiddleware::class,
        ]);
        $middleware->alias([
            'role' => \App\Http\Middleware\RoleMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (PostTooLargeException $exception, Request $request) {
            $rawLimit = strtoupper(trim((string) ini_get('post_max_size')));
            $limit = preg_replace('/([KMGT])$/', ' $1B', $rawLimit) ?: $rawLimit;
            $message = __('admin.upload_request_too_large', ['limit' => $limit]);

            if ($request->expectsJson()) {
                return response()->json([
                    'message' => $message,
                    'errors' => ['files' => [$message]],
                ], 413);
            }

            return redirect()->back()->withErrors(['files' => $message]);
        });
    })->create();
