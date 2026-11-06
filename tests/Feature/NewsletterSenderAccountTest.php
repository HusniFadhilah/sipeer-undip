<?php

namespace Tests\Feature;

use App\Jobs\SendPeerEmailJob;
use App\Mail\PeerNotificationMail;
use App\Models\AppSetting;
use App\Models\EmailCampaign;
use App\Models\NewsletterSenderAccount;
use App\Models\PeerRecord;
use App\Models\User;
use App\Services\EmailBodyFormatter;
use App\Services\NewsletterSender;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class NewsletterSenderAccountTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $role = 'super_admin'): User
    {
        return User::factory()->create(['role' => $role, 'is_active' => true]);
    }

    private function data(): array
    {
        return ['label' => 'Saved Account', 'from_address' => 'sender@university.edu', 'from_name' => 'UNDIP Team',
            'host' => 'smtp.example.org', 'port' => 587, 'encryption' => 'starttls',
            'username' => 'sender@university.edu', 'password' => 'test-only-saved-secret', 'is_active' => '1'];
    }

    private function campaignRequest(?int $accountId): array
    {
        $peer = PeerRecord::create(['year' => 2026, 'peer_type' => 'academic', 'email' => 'peer@university.edu', 'first_name' => 'Jane']);
        return ['subject' => 'Saved sender', 'body' => 'Hello', 'from_name' => 'Campaign Name',
            'response_type' => 'none', 'recipient_ids' => [$peer->id], 'sender_account_id' => $accountId];
    }

    public function test_superadmin_can_save_reuse_and_edit_encrypted_credentials(): void
    {
        $this->actingAs($this->user())->post(route('newsletter-senders.store'), $this->data() + ['default_academic' => '1'])
            ->assertSessionHasNoErrors()->assertRedirect(route('newsletter-senders.index'));
        $account = NewsletterSenderAccount::firstOrFail();
        $this->assertNotSame($this->data()['password'], DB::table('newsletter_sender_accounts')->value('password'));
        $this->assertSame($this->data()['password'], $account->password);
        $this->assertArrayNotHasKey('password', $account->toArray());
        $this->assertSame((string) $account->id, AppSetting::get('newsletter_sender_academic_id'));
        $this->get(route('newsletter-senders.edit', $account))->assertOk()->assertDontSee($this->data()['password']);
        $this->get(route('emails.compose'))->assertOk()->assertSee($account->label)->assertDontSee($this->data()['password']);
        $updated = array_replace($this->data(), ['password' => '', 'label' => 'Updated Account', 'default_employer' => '1']);
        $this->put(route('newsletter-senders.update', $account), $updated)->assertSessionHasNoErrors()->assertRedirect();
        $this->assertSame($this->data()['password'], $account->fresh()->password);
        $this->assertNull(AppSetting::get('newsletter_sender_academic_id'));
        $this->assertSame((string) $account->id, AppSetting::get('newsletter_sender_employer_id'));
        $this->assertStringNotContainsString($this->data()['password'], json_encode(DB::table('audit_logs')->pluck('metadata')));
    }

    public function test_only_superadmin_can_manage_sender_accounts(): void
    {
        $account = NewsletterSenderAccount::create($this->data());
        foreach (['admin', 'faculty'] as $role) {
            $this->actingAs($this->user($role))->get(route('newsletter-senders.index'))->assertForbidden();
            $this->post(route('newsletter-senders.store'), $this->data())->assertForbidden();
            $this->put(route('newsletter-senders.update', $account), $this->data())->assertForbidden();
        }
        $this->assertDatabaseCount('newsletter_sender_accounts', 1);
    }

    public function test_validation_never_flashes_password_or_saves_an_invalid_account(): void
    {
        $this->actingAs($this->user())->from(route('newsletter-senders.index'))->post(
            route('newsletter-senders.store'), array_replace($this->data(), ['from_address' => 'invalid'])
        )->assertSessionHasErrors('from_address');
        $this->assertNull(session()->getOldInput('password'));
        $this->assertDatabaseCount('newsletter_sender_accounts', 0);
    }

    public function test_selected_sender_is_captured_and_used_by_the_queued_job(): void
    {
        Queue::fake();
        Mail::fake();
        $account = NewsletterSenderAccount::create($this->data());
        $this->actingAs($this->user('admin'))->post(route('emails.send'), $this->campaignRequest($account->id))
            ->assertSessionHasNoErrors()->assertRedirect();
        $campaign = EmailCampaign::firstOrFail();
        $this->assertSame($account->id, $campaign->sender_account_id);
        $this->assertSame($account->id, $campaign->recipients()->firstOrFail()->sender_account_id);
        Queue::assertPushed(SendPeerEmailJob::class, function ($job) {
            $this->assertStringNotContainsString($this->data()['password'], serialize($job));
            $job->handle(app(EmailBodyFormatter::class));
            return true;
        });
        Mail::assertSent(PeerNotificationMail::class, fn ($mail) => $mail->fromAddress === $account->from_address
            && $mail->fromName === 'Campaign Name' && $mail->mailer === 'newsletter_account_' . $account->id);
    }

    public function test_changing_default_does_not_change_an_already_queued_sender(): void
    {
        Queue::fake();
        Mail::fake();
        $first = NewsletterSenderAccount::create($this->data());
        $second = NewsletterSenderAccount::create(array_replace($this->data(), ['from_address' => 'second@university.edu']));
        AppSetting::set('newsletter_sender_academic_id', (string) $first->id);
        $this->actingAs($this->user())->post(route('emails.send'), $this->campaignRequest(null))
            ->assertSessionHasNoErrors()->assertRedirect();
        AppSetting::set('newsletter_sender_academic_id', (string) $second->id);
        $this->assertSame($first->id, EmailCampaign::firstOrFail()->recipients()->firstOrFail()->sender_account_id);
        Queue::assertPushed(SendPeerEmailJob::class, function ($job) {
            $job->handle(app(EmailBodyFormatter::class));
            return true;
        });
        Mail::assertSent(PeerNotificationMail::class, fn ($mail) => $mail->fromAddress === $first->from_address);
    }

    public function test_inactive_sender_is_rejected_instead_of_falling_back(): void
    {
        Queue::fake();
        $account = NewsletterSenderAccount::create(array_replace($this->data(), ['is_active' => false]));
        $this->actingAs($this->user())->post(route('emails.send'), $this->campaignRequest($account->id))
            ->assertSessionHasErrors('sender_account_id');
        Queue::assertNothingPushed();
        $this->expectException(\RuntimeException::class);
        app(NewsletterSender::class)->resolve('academic', null, $account->id);
    }

    public function test_rotated_password_is_used_and_accounts_remain_independent(): void
    {
        $first = NewsletterSenderAccount::create($this->data());
        $second = NewsletterSenderAccount::create(array_replace($this->data(), ['username' => 'second@university.edu', 'password' => 'second-test-secret']));
        $first->update(['password' => 'rotated-test-secret']);
        $sender = app(NewsletterSender::class)->resolve('academic', null, $first->id);
        $other = app(NewsletterSender::class)->resolve('employer', null, $second->id);
        $this->assertSame('rotated-test-secret', config('mail.mailers.' . $sender['mailer'] . '.password'));
        $this->assertSame('second-test-secret', config('mail.mailers.' . $other['mailer'] . '.password'));
    }
}
