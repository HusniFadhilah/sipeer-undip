<?php

namespace Tests\Feature;

use App\Jobs\SendPeerEmailJob;
use App\Mail\PeerNotificationMail;
use App\Models\EmailCampaign;
use App\Models\EmailCampaignRecipient;
use App\Models\PeerRecord;
use App\Models\User;
use App\Services\EmailBodyFormatter;
use App\Services\NewsletterSender;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\RateLimiter;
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
