<?php

namespace App\Jobs;

use App\Mail\PeerNotificationMail;
use App\Models\EmailCampaign;
use App\Models\EmailCampaignRecipient;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendPeerEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public int $backoff = 15;

    public function __construct(
        public EmailCampaignRecipient $recipient,
        public string $subject,
        public string $body,
    ) {}

    public function handle(): void
    {
        $recipientName = $this->recipient->recipient_name ?: 'Bapak/Ibu';
        $peerType = ucfirst($this->recipient->peer_type ?? '');

        $renderedBody = strtr($this->body, [
            '{name}' => $recipientName,
            '{type}' => $peerType,
        ]);

        $campaign = EmailCampaign::with('attachments')->find($this->recipient->email_campaign_id);

        $attachmentFiles = $campaign
            ? $campaign->attachments->map(fn($a) => [
                'path' => $a->storagePath(),
                'name' => $a->original_filename,
                'mime' => $a->mime_type,
            ])->all()
            : [];

        Mail::to($this->recipient->recipient_email, $this->recipient->recipient_name ?: null)
            ->send(new PeerNotificationMail($this->subject, $renderedBody, $recipientName, $attachmentFiles));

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
