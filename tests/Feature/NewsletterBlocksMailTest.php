<?php

namespace Tests\Feature;

use App\Jobs\SendPeerEmailJob;
use App\Mail\PeerNotificationMail;
use App\Models\EmailCampaign;
use App\Models\EmailCampaignRecipient;
use App\Services\EmailBodyFormatter;
use App\Services\LibreTranslateClient;
use App\Services\NewsletterBlockRenderer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class NewsletterBlocksMailTest extends TestCase
{
    use RefreshDatabase;

    private const MARKER = NewsletterBlockRenderer::RESPONSE_MARKER;

    protected function setUp(): void
    {
        parent::setUp();
        config(['mail.default' => 'array', 'mail.from.address' => 'legacy@example.org', 'mail.from.name' => 'Legacy Sender']);
        foreach (['academic', 'employer'] as $type) {
            config(["newsletter.senders.$type.enabled" => false]);
        }
        Mail::fake();
    }

    /**
     * Run the job for one recipient and return the HTML of the mail that was sent.
     */
    private function sendJob(array $campaignAttributes, string $recipientName = 'Jane', string $language = 'id'): string
    {
        $campaign = EmailCampaign::create($campaignAttributes + [
            'subject' => 'Newsletter', 'body' => 'Hello', 'recipient_count' => 1, 'footer_language' => 'id', 'status' => 'sending',
        ]);
        $recipient = $campaign->recipients()->create([
            'peer_type' => 'academic', 'recipient_name' => $recipientName, 'email_language' => $language,
            'recipient_email' => 'jane@university.edu', 'status' => 'pending', 'tracking_token' => 'tok-' . bin2hex(random_bytes(4)),
        ]);

        (new SendPeerEmailJob($recipient, $campaign->subject, $campaign->body))->handle(app(EmailBodyFormatter::class));

        $html = null;
        Mail::assertSent(PeerNotificationMail::class, function (PeerNotificationMail $mail) use (&$html) {
            $html = $mail->render();

            return true;
        });

        return (string) $html;
    }

    private function blocksCampaign(string $body, string $responseType = 'none', array $extra = []): array
    {
        return $extra + ['body' => $body, 'layout_mode' => 'blocks', 'response_type' => $responseType];
    }

    public function test_blocks_mode_keeps_table_markup_and_skips_global_chrome(): void
    {
        $html = $this->sendJob($this->blocksCampaign('<table data-x="1"><tr><td>Halo {name}</td></tr></table>', 'none', ['open_tracking_enabled' => true]));

        $this->assertStringContainsString('<table data-x="1">', $html);
        $this->assertStringContainsString('Halo Jane', $html);
        $this->assertStringNotContainsString('wrapper', $html);
        $this->assertStringNotContainsString('accent-bar', $html);
        $this->assertStringNotContainsString('body-card', $html);
        $this->assertStringNotContainsString('class="footer"', $html);
        $this->assertStringContainsString('/newsletter/open/', $html);
    }

    public function test_response_box_replaces_marker_in_place(): void
    {
        $html = $this->sendJob($this->blocksCampaign('Alpha' . self::MARKER . 'Bravo', 'yes_no'));

        $this->assertStringNotContainsString('sipeer-response', $html);
        $choice = strpos($html, '?choice=yes');
        $this->assertNotFalse($choice);
        $a = strpos($html, 'Alpha');
        $b = strpos($html, 'Bravo');
        $this->assertLessThan($choice, $a);
        $this->assertLessThan($b, $choice);
        $this->assertSame(1, substr_count($html, '?choice=yes'));
    }

    public function test_marker_removed_when_response_none(): void
    {
        $html = $this->sendJob($this->blocksCampaign('Alpha' . self::MARKER . 'Bravo', 'none'));

        $this->assertStringNotContainsString('sipeer-response', $html);
        $this->assertStringNotContainsString('?choice=', $html);
        $this->assertMatchesRegularExpression('/Alpha\s*Bravo/', $html);
    }

    public function test_box_appended_when_marker_missing_but_response_enabled(): void
    {
        $html = $this->sendJob($this->blocksCampaign('<p>Only body</p>', 'yes_no'));

        $body = strpos($html, 'Only body');
        $choice = strpos($html, '?choice=yes');
        $this->assertNotFalse($choice);
        $this->assertLessThan($choice, $body);
        $this->assertSame(1, substr_count($html, '?choice=yes'));
    }

    public function test_blocks_translation_splits_around_marker(): void
    {
        $this->app->instance(LibreTranslateClient::class, new class extends LibreTranslateClient {
            public function translate(string $text, string $source, string $target, string $format = 'text'): string
            {
                return $text === '' ? '' : '[EN]' . $text;
            }
        });

        $html = $this->sendJob($this->blocksCampaign('Alpha' . self::MARKER . 'Bravo', 'yes_no'), 'Jane', 'en');

        $this->assertStringContainsString('[EN]Alpha', $html);
        $this->assertStringContainsString('[EN]Bravo', $html);
        $this->assertStringNotContainsString('[EN]<!--', $html);
        $this->assertStringNotContainsString('sipeer-response', $html);
        $a = strpos($html, '[EN]Alpha');
        $choice = strpos($html, '?choice=yes');
        $b = strpos($html, '[EN]Bravo');
        $this->assertNotFalse($choice);
        $this->assertLessThan($choice, $a);
        $this->assertLessThan($b, $choice);
        $this->assertSame(1, substr_count($html, '?choice=yes'));
    }

    public function test_blocks_translation_never_sends_the_marker_to_the_translator(): void
    {
        $translator = new class extends LibreTranslateClient {
            public array $seen = [];

            public function translate(string $text, string $source, string $target, string $format = 'text'): string
            {
                $this->seen[] = $text;

                return $text === '' ? '' : '[EN]' . $text;
            }
        };
        $this->app->instance(LibreTranslateClient::class, $translator);

        $this->sendJob($this->blocksCampaign('Alpha' . self::MARKER . 'Bravo', 'yes_no'), 'Jane', 'en');

        $this->assertContains('Alpha', $translator->seen);
        $this->assertContains('Bravo', $translator->seen);
        foreach ($translator->seen as $text) {
            $this->assertStringNotContainsString('sipeer-response', $text);
        }
    }

    public function test_recipient_name_html_is_escaped_in_blocks(): void
    {
        $html = $this->sendJob($this->blocksCampaign('<table><tr><td>Hi {name}</td></tr></table>'), '<b>X</b>');

        $this->assertStringContainsString('&lt;b&gt;X&lt;/b&gt;', $html);
        $this->assertStringNotContainsString('<b>X</b>', $html);
    }

    public function test_render_trusted_keeps_tables_and_escapes_placeholders_only(): void
    {
        $out = app(EmailBodyFormatter::class)->renderTrusted('<table><tr><td style="color:red">{name} {type}</td></tr></table>', '<i>N</i>', 'Academic');

        $this->assertSame('<table><tr><td style="color:red">&lt;i&gt;N&lt;/i&gt; Academic</td></tr></table>', $out);
    }

    public function test_rich_mode_output_unchanged(): void
    {
        $html = $this->sendJob(['body' => '<p>Hello {name}</p>', 'response_type' => 'yes_no']);

        $this->assertStringContainsString('class="wrapper"', $html);
        $this->assertStringContainsString('class="accent-bar"', $html);
        $this->assertStringContainsString('class="header"', $html);
        $this->assertStringContainsString('class="body-card"', $html);
        $this->assertStringContainsString('<p>Hello Jane</p>', $html);
        $this->assertSame(1, substr_count($html, '?choice=yes'));
        $this->assertStringContainsString('<hr class="divider">', $html);
    }
}
