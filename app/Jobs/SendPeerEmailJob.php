<?php

namespace App\Jobs;

use App\Mail\PeerNotificationMail;
use App\Models\EmailCampaign;
use App\Models\EmailCampaignRecipient;
use App\Services\EmailBodyFormatter;
use App\Services\NewsletterSender;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\Middleware\RateLimited;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendPeerEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public int $backoff = 15;

    public int $maxExceptions = 3;

    public ?int $retryDeadline = null;

    public function __construct(
        public EmailCampaignRecipient $recipient,
        public string $subject,
        public string $body,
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
    {
        $recipientName = $this->recipient->recipient_name ?: 'Bapak/Ibu';
        $peerType = ucfirst($this->recipient->peer_type ?? '');

        $renderedBody = $bodyFormatter->render($this->body, $recipientName, $peerType);

        $campaign = EmailCampaign::with('attachments')->find($this->recipient->email_campaign_id);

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
                $this->subject, $renderedBody, $recipientName, $attachmentFiles,
                $sender['address'], $sender['name']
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
        $pending = $campaign->recipients()->where('status', 'pending')->count();

        $status = $pending > 0
            ? 'sending'
            : ($failed === 0 ? 'completed' : ($sent === 0 ? 'failed' : 'partial_failed'));

        $campaign->update([
            'sent_count'   => $sent,
            'failed_count' => $failed,
            'status'       => $status,
            'sent_at'      => $pending === 0 ? now() : $campaign->sent_at,
        ]);
    }
}
