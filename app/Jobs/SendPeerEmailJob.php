<?php

namespace App\Jobs;

use App\Mail\PeerNotificationMail;
use App\Models\EmailCampaign;
use App\Models\EmailCampaignRecipient;
use App\Services\EmailBodyFormatter;
use App\Services\NewsletterSender;
use App\Services\EmailBodyFormatter;
use App\Services\NewsletterSender;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\Middleware\RateLimited;
use Illuminate\Queue\Middleware\RateLimited;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\DB;

class SendPeerEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public int $backoff = 15;

    public int $maxExceptions = 3;

    public bool $deleteWhenMissingModels = true;

    public ?int $retryDeadline = null;

    public int $maxExceptions = 3;

    public bool $deleteWhenMissingModels = true;

    public ?int $retryDeadline = null;

    public function __construct(
        public EmailCampaignRecipient $recipient,
        public string $subject,
        public string $body,
    ) {
        $this->retryDeadline = now()->addDay()->timestamp;
    }
    ) {
        $this->retryDeadline = now()->addDay()->timestamp;
    }

    public function middleware(): array
    {
        // Existing serialized jobs retain their previous retry policy.
        return $this->retryDeadline === null ? [] : [new RateLimited('newsletter-smtp')];
    }

    public function retryUntil(): \DateTimeInterface
    {
        // Rate-limit releases may exceed three attempts; actual exceptions are
        // still capped at three, and the deadline stays fixed across retries.
        return \Illuminate\Support\Carbon::createFromTimestamp($this->retryDeadline ?? now()->addDay()->timestamp);
    }

    public function handle(EmailBodyFormatter $bodyFormatter): void
    public function middleware(): array
    {
        // Existing serialized jobs retain their previous retry policy.
        return $this->retryDeadline === null ? [] : [new RateLimited('newsletter-smtp')];
    }

    public function retryUntil(): \DateTimeInterface
    {
        // Rate-limit releases may exceed three attempts; actual exceptions are
        // still capped at three, and the deadline stays fixed across retries.
        return \Illuminate\Support\Carbon::createFromTimestamp($this->retryDeadline ?? now()->addDay()->timestamp);
    }

    public function handle(EmailBodyFormatter $bodyFormatter): void
    {
        $canSend = DB::transaction(function (): bool {
            $campaign = EmailCampaign::query()
                ->whereKey($this->recipient->email_campaign_id)
                ->lockForUpdate()
                ->first();
            $recipient = EmailCampaignRecipient::query()
                ->whereKey($this->recipient->getKey())
                ->lockForUpdate()
                ->first();

            if (! $recipient) {
                return false;
            }

            if (! $campaign || $campaign->status !== 'sending') {
                if (in_array($recipient->status, ['pending', 'processing'], true)) {
                    $recipient->update(['status' => 'cancelled']);
                }

                return false;
            }

            if (! in_array($recipient->status, ['pending', 'processing'], true)) {
                return false;
            }

            $recipient->update(['status' => 'processing']);

            return true;
        });

        if (! $canSend) {
            $this->syncCampaignCounts();

            return;
        }

        $this->recipient->refresh();
        $canSend = DB::transaction(function (): bool {
            $campaign = EmailCampaign::query()
                ->whereKey($this->recipient->email_campaign_id)
                ->lockForUpdate()
                ->first();
            $recipient = EmailCampaignRecipient::query()
                ->whereKey($this->recipient->getKey())
                ->lockForUpdate()
                ->first();

            if (! $recipient) {
                return false;
            }

            if (! $campaign || $campaign->status !== 'sending') {
                if (in_array($recipient->status, ['pending', 'processing'], true)) {
                    $recipient->update(['status' => 'cancelled']);
                }

                return false;
            }

            if (! in_array($recipient->status, ['pending', 'processing'], true)) {
                return false;
            }

            $recipient->update(['status' => 'processing']);

            return true;
        });

        if (! $canSend) {
            $this->syncCampaignCounts();

            return;
        }

        $this->recipient->refresh();
        $recipientName = $this->recipient->recipient_name ?: 'Bapak/Ibu';
        $peerType = ucfirst($this->recipient->peer_type ?? '');

        $renderedBody = $bodyFormatter->render($this->body, $recipientName, $peerType);
        $renderedBody = $bodyFormatter->render($this->body, $recipientName, $peerType);

        $campaign = EmailCampaign::with('attachments')->find($this->recipient->email_campaign_id);

        $trackingUrl = $campaign?->open_tracking_enabled && $this->recipient->tracking_token
            ? route('newsletter.open', $this->recipient->tracking_token)
            : null;
        $responseUrl = $campaign && $campaign->response_type !== 'none' && $this->recipient->tracking_token
            ? route('newsletter.response', $this->recipient->tracking_token)
            : null;

        $trackingUrl = $campaign?->open_tracking_enabled && $this->recipient->tracking_token
            ? route('newsletter.open', $this->recipient->tracking_token)
            : null;
        $responseUrl = $campaign && $campaign->response_type !== 'none' && $this->recipient->tracking_token
            ? route('newsletter.response', $this->recipient->tracking_token)
            : null;

        $attachmentFiles = $campaign
            ? $campaign->attachments->map(fn($a) => [
                'path' => $a->storagePath(),
                'name' => $a->original_filename,
                'mime' => $a->mime_type,
            ])->all()
            : [];

        $sender = app(NewsletterSender::class)->resolve(
            $this->recipient->peer_type, $campaign?->from_name,
            $this->recipient->sender_account_id ?? $campaign?->sender_account_id
        );
        if ($sender['account_id'] !== null) {
            Mail::purge($sender['mailer']);
        }
        Mail::mailer($sender['mailer'])
            ->to($this->recipient->recipient_email, $this->recipient->recipient_name ?: null)
            ->send(new PeerNotificationMail(
                emailSubject: $this->subject,
                emailBody: $renderedBody,
                recipientName: $recipientName,
                attachmentFiles: $attachmentFiles,
                fromAddress: $sender['address'],
                fromName: $sender['name'],
                trackingUrl: $trackingUrl,
                responseUrl: $responseUrl,
                responseType: $campaign?->response_type ?? 'none',
                responseQuestion: $campaign?->response_question,
                responseOptions: $campaign?->response_options ?? [],
                footerLanguage: $campaign?->footer_language ?? 'id',
            ));

        $this->recipient->update([
            'status'        => 'sent',
            'error_message' => null,
            'sent_at'       => now(),
        ]);

        $this->syncCampaignCounts();
    }

    public function failed(\Throwable $e): void
    {
        $this->recipient->update([
            'status'        => 'failed',
            'error_message' => $e->getMessage(),
        ]);

        $this->syncCampaignCounts();
    }

    private function syncCampaignCounts(): void
    {
        $campaign = EmailCampaign::find($this->recipient->email_campaign_id);
        if (! $campaign) {
            return;
        }

        $sent    = $campaign->recipients()->where('status', 'sent')->count();
        $failed  = $campaign->recipients()->where('status', 'failed')->count();
        $pending = $campaign->recipients()->whereIn('status', ['pending', 'processing'])->count();
        $pending = $campaign->recipients()->whereIn('status', ['pending', 'processing'])->count();

        $status = $campaign->status === 'cancelled'
            ? 'cancelled'
            : ($pending > 0
                ? 'sending'
                : ($failed === 0 ? 'completed' : ($sent === 0 ? 'failed' : 'partial_failed')));
        $status = $campaign->status === 'cancelled'
            ? 'cancelled'
            : ($pending > 0
                ? 'sending'
                : ($failed === 0 ? 'completed' : ($sent === 0 ? 'failed' : 'partial_failed')));

        $campaign->update([
            'sent_count'   => $sent,
            'failed_count' => $failed,
            'status'       => $status,
            'sent_at'      => $status !== 'cancelled' && $pending === 0 ? now() : $campaign->sent_at,
            'sent_at'      => $status !== 'cancelled' && $pending === 0 ? now() : $campaign->sent_at,
        ]);
    }
}
