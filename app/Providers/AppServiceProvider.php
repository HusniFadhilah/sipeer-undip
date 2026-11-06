<?php

namespace App\Providers;

use App\Jobs\SendPeerEmailJob;
use App\Services\NewsletterSender;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        RateLimiter::for('newsletter-smtp', function (SendPeerEmailJob $job) {
            $sender = app(NewsletterSender::class)->resolve(
                $job->recipient->peer_type, null,
                $job->recipient->sender_account_id ?? $job->recipient->campaign?->sender_account_id
            );

            // Microsoft 365 client SMTP submission allows 30 messages/minute.
            return Limit::perMinute(25)->by(mb_strtolower($sender['address']));
        });
    }
}
