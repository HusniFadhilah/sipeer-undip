<?php

namespace Tests\Feature;

use App\Jobs\SendPeerEmailJob;
use App\Models\AppSetting;
use App\Models\PeerRecord;
use App\Models\User;
use App\Services\NewsletterEmailTemplateSettings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class NewsletterBodyLimitTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config([
            'mail.default' => 'array',
            'mail.from.address' => 'legacy@example.org',
            'mail.from.name' => 'Legacy Sender',
            'newsletter.senders.academic' => ['enabled' => true, 'mailer' => 'newsletter_academic', 'address' => 'academic@example.org', 'name' => 'Academic'],
            'mail.mailers.newsletter_academic' => ['transport' => 'smtp', 'host' => 'smtp.example.org', 'port' => 587, 'username' => 'academic@example.org', 'password' => 'test-only-smtp-secret'],
        ]);
    }

    private function user(string $role): User
    {
        return User::factory()->create(['role' => $role, 'is_active' => true]);
    }

    private function sendPayload(string $body): array
    {
        $recipient = PeerRecord::create(['year' => 2026, 'peer_type' => 'academic', 'first_name' => 'Ada', 'email' => 'ada@university.edu']);

        return [
            'subject' => 'Long newsletter',
            'email_language' => 'id',
            'recipient_name_fallback' => 'Bapak/Ibu',
            'from_name' => 'UNDIP Global Engagement',
            'response_type' => 'none',
            'body' => $body,
            'recipient_ids' => [$recipient->id],
        ];
    }

    private function templatePayload(array $overrides = []): array
    {
        $current = app(NewsletterEmailTemplateSettings::class)->current();

        return array_merge(array_intersect_key($current, array_flip([
            'header_html', 'footer_html_id', 'footer_html_en', 'header_background', 'header_text_color',
            'accent_color', 'body_font_family', 'body_font_size', 'body_text_color', 'footer_background',
            'footer_text_color', 'footer_font_size', 'body_max_chars',
        ])), $overrides);
    }

    public function test_default_limit_is_100000_and_allows_a_body_over_10000_characters(): void
    {
        $this->assertSame(100000, app(NewsletterEmailTemplateSettings::class)->bodyMaxChars());
        Queue::fake();

        $this->actingAs($this->user('admin'))
            ->post(route('emails.send'), $this->sendPayload('<p>' . str_repeat('lorem ipsum ', 1500) . '</p>'))
            ->assertSessionHasNoErrors();

        Queue::assertPushed(SendPeerEmailJob::class);
    }

    public function test_body_over_the_configured_limit_is_rejected(): void
    {
        Queue::fake();
        AppSetting::set('newsletter_email_template_body_max_chars', '5000');

        $this->actingAs($this->user('admin'))
            ->post(route('emails.send'), $this->sendPayload('<p>' . str_repeat('a', 5001) . '</p>'))
            ->assertSessionHasErrors('body');

        Queue::assertNothingPushed();
    }

    public function test_raising_the_limit_allows_a_longer_body(): void
    {
        Queue::fake();
        AppSetting::set('newsletter_email_template_body_max_chars', '300000');

        $this->actingAs($this->user('admin'))
            ->post(route('emails.send'), $this->sendPayload('<p>' . str_repeat('a', 150000) . '</p>'))
            ->assertSessionHasNoErrors();

        Queue::assertPushed(SendPeerEmailJob::class);
    }

    public function test_invalid_stored_value_falls_back_to_the_default(): void
    {
        foreach (['abc', '0', '999', '1000001', ''] as $stored) {
            AppSetting::set('newsletter_email_template_body_max_chars', $stored);
            $this->assertSame(100000, app(NewsletterEmailTemplateSettings::class)->bodyMaxChars(), "stored: {$stored}");
        }
    }

    public function test_super_admin_can_save_the_limit(): void
    {
        $this->actingAs($this->user('super_admin'))
            ->put(route('newsletter-email-template.update'), $this->templatePayload(['body_max_chars' => 250000]))
            ->assertSessionHasNoErrors();

        $this->assertSame(250000, app(NewsletterEmailTemplateSettings::class)->bodyMaxChars());
    }

    public function test_limit_outside_the_allowed_range_is_rejected(): void
    {
        $super = $this->user('super_admin');

        foreach ([999, 1000001, 'abc', ''] as $value) {
            $this->actingAs($super)
                ->put(route('newsletter-email-template.update'), $this->templatePayload(['body_max_chars' => $value]))
                ->assertSessionHasErrors('body_max_chars');
        }

        $this->assertSame(100000, app(NewsletterEmailTemplateSettings::class)->bodyMaxChars());
    }

    public function test_regular_admin_cannot_change_the_limit(): void
    {
        $this->actingAs($this->user('admin'))
            ->put(route('newsletter-email-template.update'), $this->templatePayload(['body_max_chars' => 250000]))
            ->assertForbidden();

        $this->assertSame(100000, app(NewsletterEmailTemplateSettings::class)->bodyMaxChars());
    }
}
