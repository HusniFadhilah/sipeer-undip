<?php

namespace Tests\Feature;

use App\Jobs\SendPeerEmailJob;
use App\Mail\PeerNotificationMail;
use App\Models\EmailCampaign;
use App\Models\EmailCampaignAttachment;
use App\Models\EmailCampaignRecipient;
use App\Models\PeerRecord;
use App\Models\User;
use App\Services\EmailBodyFormatter;
use App\Services\NewsletterSender;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class NewsletterSenderTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['mail.default' => 'array', 'mail.from.address' => 'legacy@example.org', 'mail.from.name' => 'Legacy Sender']);
        foreach (['academic', 'employer'] as $type) {
            config([
                "newsletter.senders.$type" => ['enabled' => true, 'mailer' => "newsletter_$type", 'address' => "$type@example.org", 'name' => ucfirst($type)],
                "mail.mailers.newsletter_$type" => ['transport' => 'smtp', 'host' => 'smtp.example.org', 'port' => 587, 'username' => "$type@example.org", 'password' => 'test-only-smtp-secret'],
            ]);
        }
    }

    private function admin(): User
    {
        return User::factory()->create(['role' => 'super_admin', 'is_active' => true]);
    }

    private function recipient(EmailCampaign $campaign, string $type): EmailCampaignRecipient
    {
        return $campaign->recipients()->create([
            'peer_type' => $type, 'recipient_name' => 'Jane',
            'recipient_email' => 'jane@university.edu', 'status' => 'pending',
        ]);
    }

    public function test_compose_shows_custom_sender_name_and_only_public_account_details(): void
    {
        $this->actingAs($this->admin())->get(route('emails.compose'))
            ->assertOk()->assertSee('name="from_name"', false)
            ->assertSee('academic@example.org')->assertSee('employer@example.org')
            ->assertDontSee('test-only-smtp-secret');
    }

    public function test_mixed_campaign_saves_custom_name_and_queues_both_recipient_types(): void
    {
        Queue::fake();
        $academic = PeerRecord::create(['year' => 2026, 'peer_type' => 'academic', 'first_name' => 'Academic', 'email' => 'a@university.edu']);
        $employer = PeerRecord::create(['year' => 2026, 'peer_type' => 'employer', 'first_name' => 'Employer', 'email' => 'e@company.org']);
        $this->actingAs($this->admin())->post(route('emails.send'), [
            'subject' => 'Newsletter', 'body' => '<p>Hello {name}</p>',
            'response_type' => 'none',
            'from_name' => 'UNDIP Global Engagement', 'recipient_ids' => [$academic->id, $employer->id],
        ])->assertSessionHasNoErrors()->assertRedirect();
        $campaign = EmailCampaign::firstOrFail();
        $this->assertSame('UNDIP Global Engagement', $campaign->from_name);
        $this->assertSame(2, $campaign->recipient_count);
        Queue::assertPushed(SendPeerEmailJob::class, 2);
    }

    public function test_jobs_route_accounts_independently_and_keep_the_campaign_name(): void
    {
        Mail::fake();
        $campaign = EmailCampaign::create(['subject' => 'Newsletter', 'body' => 'Hello {name}', 'from_name' => 'Custom UNDIP Name', 'recipient_count' => 2]);
        foreach (['academic', 'employer'] as $type) {
            $recipient = $this->recipient($campaign, $type);
            (new SendPeerEmailJob($recipient, $campaign->subject, $campaign->body))->handle(app(EmailBodyFormatter::class));
            Mail::assertSent(PeerNotificationMail::class, function ($mail) use ($type) {
                if ($mail->mailer !== "newsletter_$type") {
                    return false;
                }
                $this->assertSame("$type@example.org", $mail->envelope()->from->address);
                $this->assertSame('Custom UNDIP Name', $mail->envelope()->from->name);
                $this->assertSame("$type@example.org", $mail->envelope()->replyTo[0]->address);
                $this->assertStringContainsString("mailto:$type@example.org", $mail->headers()->text['List-Unsubscribe']);
                $this->assertStringContainsString("$type@example.org", $mail->render());
                $this->assertStringContainsString('Hello Jane', $mail->emailBodyText);

                return $mail->mailer === "newsletter_$type" && $mail->fromAddress === "$type@example.org";
            });
        }
        Mail::assertSentCount(2);
        $this->assertSame('completed', $campaign->fresh()->status);
    }

    public function test_legacy_campaign_uses_default_mailer_when_profiles_are_disabled(): void
    {
        config(['newsletter.senders.academic.enabled' => false]);
        Mail::fake();
        $campaign = EmailCampaign::create(['subject' => 'Legacy', 'body' => 'Hello', 'recipient_count' => 1]);
        (new SendPeerEmailJob($this->recipient($campaign, 'academic'), 'Legacy', 'Hello'))->handle(app(EmailBodyFormatter::class));
        Mail::assertSent(PeerNotificationMail::class, fn ($mail) => $mail->mailer === 'array'
            && $mail->fromAddress === 'legacy@example.org' && $mail->fromName === 'Legacy Sender');
    }

    public function test_sender_name_and_misconfigured_accounts_are_rejected_before_queueing(): void
    {
        Queue::fake();
        $peer = PeerRecord::create(['year' => 2026, 'peer_type' => 'academic', 'email' => 'a@university.edu']);
        $data = ['subject' => 'Test', 'body' => 'Hello', 'response_type' => 'none', 'from_name' => "Bad\r\nBcc: other@example.org", 'recipient_ids' => [$peer->id]];
        $this->actingAs($this->admin())->post(route('emails.send'), $data)->assertSessionHasErrors('from_name');
        $data['from_name'] = 'Valid Name';
        config(['mail.mailers.newsletter_academic.password' => '']);
        $this->post(route('emails.send'), $data)->assertSessionHasErrors('sender');
        $this->assertDatabaseCount('email_campaigns', 0);
        Queue::assertNothingPushed();
    }

    public function test_preview_uses_the_correct_sender_footer_without_sending_mail(): void
    {
        Mail::fake();
        $this->actingAs($this->admin())->post(route('emails.preview.post'), [
            'subject' => 'Preview', 'body' => 'Hello {name}', 'type' => 'employer', 'from_name' => 'Custom Name',
        ])->assertOk()->assertSee('employer@example.org')->assertDontSee('legacy@example.org');
        Mail::assertNothingSent();
    }

    public function test_retry_keeps_the_saved_sender_name(): void
    {
        Queue::fake();
        Mail::fake();
        $campaign = EmailCampaign::create(['subject' => 'Retry', 'body' => 'Hello', 'from_name' => 'Saved Name', 'recipient_count' => 1, 'status' => 'failed', 'failed_count' => 1]);
        $recipient = $this->recipient($campaign, 'employer');
        $recipient->update(['status' => 'failed']);
        config(['mail.from.name' => 'Changed Global Name']);
        $this->actingAs($this->admin())->post(route('emails.retry', $campaign))->assertRedirect();
        Queue::assertPushed(SendPeerEmailJob::class, function ($job) {
            $job->handle(app(EmailBodyFormatter::class));
            return true;
        });
        Mail::assertSent(PeerNotificationMail::class, fn ($mail) => $mail->fromName === 'Saved Name' && $mail->mailer === 'newsletter_employer');
    }

    public function test_bulk_retry_only_queues_failed_recipients_from_selected_campaigns(): void
    {
        Queue::fake();

        $failedCampaign = EmailCampaign::create([
            'subject' => 'Campaign with failure',
            'body' => 'Hello',
            'status' => 'partial_failed',
            'recipient_count' => 2,
            'sent_count' => 1,
            'failed_count' => 1,
        ]);
        $failed = $this->recipient($failedCampaign, 'academic');
        $failed->update(['status' => 'failed']);
        $sent = $this->recipient($failedCampaign, 'academic');
        $sent->update(['status' => 'sent']);

        $completedCampaign = EmailCampaign::create([
            'subject' => 'Already sent',
            'body' => 'Hello',
            'status' => 'completed',
            'recipient_count' => 1,
            'sent_count' => 1,
        ]);
        $alreadySent = $this->recipient($completedCampaign, 'employer');
        $alreadySent->update(['status' => 'sent']);

        $this->actingAs($this->admin())
            ->post(route('emails.bulk-retry-failed'), [
                'campaign_ids' => [$failedCampaign->id, $completedCampaign->id],
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertDatabaseHas('email_campaigns', ['id' => $failedCampaign->id, 'status' => 'sending']);
        $this->assertDatabaseHas('email_campaign_recipients', ['id' => $failed->id, 'status' => 'pending']);
        $this->assertDatabaseHas('email_campaign_recipients', ['id' => $sent->id, 'status' => 'sent']);
        $this->assertDatabaseHas('email_campaign_recipients', ['id' => $alreadySent->id, 'status' => 'sent']);
        Queue::assertPushed(SendPeerEmailJob::class, 1);
    }

    public function test_bulk_resend_creates_a_new_campaign_and_keeps_shared_attachments_until_last_history_is_deleted(): void
    {
        Queue::fake();
        Storage::fake('local');
        Storage::disk('local')->put('email-attachments/notice.pdf', 'attachment contents');

        $campaign = EmailCampaign::create([
            'subject' => 'Original newsletter',
            'subject_prefix' => '[UNDIP]',
            'body' => '<p>Hello {name}</p>',
            'status' => 'completed',
            'recipient_count' => 1,
            'sent_count' => 1,
        ]);
        $originalRecipient = $this->recipient($campaign, 'academic');
        $originalRecipient->update([
            'status' => 'sent',
            'tracking_token' => 'original-tracking-token',
            'sent_at' => now(),
        ]);
        EmailCampaignAttachment::create([
            'email_campaign_id' => $campaign->id,
            'original_filename' => 'notice.pdf',
            'stored_filename' => 'notice.pdf',
            'file_size' => 19,
            'mime_type' => 'application/pdf',
        ]);

        $this->actingAs($this->admin())
            ->post(route('emails.bulk-resend'), ['campaign_ids' => [$campaign->id]])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertDatabaseHas('email_campaigns', ['id' => $campaign->id, 'status' => 'completed', 'sent_count' => 1]);
        $resend = EmailCampaign::query()->where('id', '!=', $campaign->id)->firstOrFail();
        $this->assertSame('[UNDIP]', $resend->subject_prefix);
        $this->assertSame('sending', $resend->status);
        $resendRecipient = $resend->recipients()->firstOrFail();
        $this->assertSame('pending', $resendRecipient->status);
        $this->assertSame($originalRecipient->recipient_email, $resendRecipient->recipient_email);
        $this->assertNotSame('original-tracking-token', $resendRecipient->tracking_token);
        $this->assertSame('notice.pdf', $resend->attachments()->firstOrFail()->stored_filename);
        Queue::assertPushed(SendPeerEmailJob::class, 1);

        $campaign->delete();
        Storage::disk('local')->assertExists('email-attachments/notice.pdf');
        $resend->delete();
        Storage::disk('local')->assertMissing('email-attachments/notice.pdf');
    }

    public function test_bulk_delete_removes_finished_campaigns_and_skips_campaigns_still_sending(): void
    {
        $finished = EmailCampaign::create([
            'subject' => 'Finished campaign',
            'body' => 'Hello',
            'status' => 'completed',
            'recipient_count' => 0,
        ]);
        $sending = EmailCampaign::create([
            'subject' => 'Sending campaign',
            'body' => 'Hello',
            'status' => 'sending',
            'recipient_count' => 1,
        ]);

        $this->actingAs($this->admin())
            ->delete(route('emails.bulk-destroy'), [
                'campaign_ids' => [$finished->id, $sending->id],
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('email_campaigns', ['id' => $finished->id]);
        $this->assertDatabaseHas('email_campaigns', ['id' => $sending->id, 'status' => 'sending']);
    }

    public function test_accounts_have_independent_rate_limits_and_a_fixed_retry_deadline(): void
    {
        $campaign = EmailCampaign::create(['subject' => 'Rate', 'body' => 'Hello']);
        $academic = new SendPeerEmailJob($this->recipient($campaign, 'academic'), 'Rate', 'Hello');
        $employer = new SendPeerEmailJob($this->recipient($campaign, 'employer'), 'Rate', 'Hello');
        $limiter = RateLimiter::limiter('newsletter-smtp');
        $this->assertSame(25, $limiter($academic)->maxAttempts);
        $this->assertNotSame($limiter($academic)->key, $limiter($employer)->key);
        $deadline = $academic->retryUntil()->getTimestamp();
        $this->travel(15)->minutes();
        $this->assertSame($deadline, $academic->retryUntil()->getTimestamp());
        $this->assertCount(1, $academic->middleware());
        $this->assertStringNotContainsString('test-only-smtp-secret', serialize($academic));
    }
}
