<?php

namespace Tests\Feature;

use App\Jobs\SendPeerEmailJob;
use App\Models\EmailCampaign;
use App\Models\NewsletterTemplate;
use App\Models\PeerRecord;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class NewsletterBlocksComposeTest extends TestCase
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

    private function admin(): User
    {
        return User::factory()->create(['role' => 'super_admin', 'is_active' => true]);
    }

    private function blocks(): array
    {
        return [
            ['type' => 'header', 'title' => 'Hello Header'],
            ['type' => 'text', 'text' => 'Dear {name}'],
            ['type' => 'response'],
        ];
    }

    private function payload(array $overrides = []): array
    {
        $recipient = PeerRecord::create(['year' => 2026, 'peer_type' => 'academic', 'first_name' => 'Ada', 'email' => 'ada@university.edu']);

        return array_merge([
            'subject' => 'Block newsletter',
            'email_language' => 'id',
            'recipient_name_fallback' => 'Bapak/Ibu',
            'from_name' => 'UNDIP Global Engagement',
            'response_type' => 'none',
            'layout_mode' => 'blocks',
            'blocks_json' => json_encode($this->blocks()),
            'style_json' => json_encode([]),
            'recipient_ids' => [$recipient->id],
        ], $overrides);
    }

    public function test_send_in_blocks_mode_stores_rendered_body_and_layout(): void
    {
        Queue::fake();

        $this->actingAs($this->admin())->post(route('emails.send'), $this->payload())
            ->assertSessionHasNoErrors()->assertRedirect();

        $campaign = EmailCampaign::firstOrFail();
        $this->assertSame('blocks', $campaign->layout_mode);
        $this->assertStringContainsString('<table', $campaign->body);
        $this->assertStringContainsString('Hello Header', $campaign->body);
        $this->assertCount(3, $campaign->layout_blocks['blocks']);
        $this->assertSame('header', $campaign->layout_blocks['blocks'][0]['type']);
        $this->assertArrayHasKey('font', $campaign->layout_blocks['style']);
        $this->assertNull($campaign->newsletter_template_id);
        Queue::assertPushed(SendPeerEmailJob::class, 1);
    }

    public function test_send_in_blocks_mode_records_selected_template(): void
    {
        Queue::fake();
        $template = NewsletterTemplate::query()->where('name', 'UNDIP Monthly')->firstOrFail();

        $this->actingAs($this->admin())->post(route('emails.send'), $this->payload(['newsletter_template_id' => $template->id]))
            ->assertSessionHasNoErrors();

        $this->assertSame($template->id, EmailCampaign::firstOrFail()->newsletter_template_id);
    }

    public function test_send_rejects_unknown_template_id(): void
    {
        Queue::fake();

        $this->actingAs($this->admin())->post(route('emails.send'), $this->payload(['newsletter_template_id' => 999999]))
            ->assertSessionHasErrors('newsletter_template_id');
        $this->assertSame(0, EmailCampaign::count());
    }

    public function test_request_supplied_body_is_never_stored_in_blocks_mode(): void
    {
        Queue::fake();
        $evil = '<script>alert(1)</script><p>EVIL-BODY-MARKER</p>';

        $this->actingAs($this->admin())->post(route('emails.send'), $this->payload(['body' => $evil]))
            ->assertSessionHasNoErrors();

        $campaign = EmailCampaign::firstOrFail();
        $this->assertStringNotContainsString('<script>', $campaign->body);
        $this->assertStringNotContainsString('EVIL-BODY-MARKER', $campaign->body);
        $this->assertStringContainsString('Hello Header', $campaign->body);
        Queue::assertPushed(SendPeerEmailJob::class, fn (SendPeerEmailJob $job) => ! str_contains(json_encode($job), 'EVIL-BODY-MARKER'));
    }

    public function test_script_inside_block_content_is_neutralised_in_stored_body(): void
    {
        Queue::fake();
        $blocks = [
            ['type' => 'header', 'title' => '<script>alert(1)</script>Title'],
            ['type' => 'text', 'text' => 'ok <script>alert(2)</script>'],
        ];

        $this->actingAs($this->admin())->post(route('emails.send'), $this->payload(['blocks_json' => json_encode($blocks)]))
            ->assertSessionHasNoErrors();

        $this->assertStringNotContainsString('<script', EmailCampaign::firstOrFail()->body);
    }

    public function test_send_blocks_with_invalid_json_returns_validation_error(): void
    {
        Queue::fake();

        foreach (['{bad', '"x"', '[]', json_encode([['type' => 'nope']])] as $bad) {
            $this->actingAs($this->admin())->post(route('emails.send'), $this->payload(['blocks_json' => $bad]))
                ->assertSessionHasErrors('blocks_json');
        }

        $this->assertSame(0, EmailCampaign::count());
        Queue::assertNothingPushed();
    }

    public function test_preview_blocks_returns_html_and_bad_json_returns_422(): void
    {
        $admin = $this->admin();

        $response = $this->actingAs($admin)->post(route('emails.preview.post'), [
            'layout_mode' => 'blocks',
            'subject' => 'Preview',
            'blocks_json' => json_encode($this->blocks()),
            'style_json' => json_encode([]),
            'response_type' => 'yes_no',
            'response_question' => 'Will you attend?',
            'name' => 'Budi',
        ]);
        $response->assertOk();
        $response->assertSee('Hello Header', false);
        $response->assertSee('Dear Budi', false);
        $response->assertSee('Will you attend?', false);
        $this->assertStringNotContainsString('sipeer-response', $response->getContent());

        $this->actingAs($admin)->postJson(route('emails.preview.post'), [
            'layout_mode' => 'blocks',
            'blocks_json' => '{bad',
        ])->assertStatus(422)->assertJsonStructure(['error']);
    }

    public function test_preview_wraps_response_box_in_posted_style(): void
    {
        $response = $this->actingAs($this->admin())->post(route('emails.preview.post'), [
            'layout_mode' => 'blocks',
            'subject' => 'Preview',
            'blocks_json' => json_encode($this->blocks()),
            'style_json' => json_encode(['page_background' => '#abcdef', 'content_background' => '#fedcba', 'font' => 'Verdana']),
            'response_type' => 'yes_no',
            'response_question' => 'Will you attend?',
        ])->assertOk();

        $html = $response->getContent();
        // One page table for the rendered segment, one around the response box.
        $this->assertSame(2, substr_count($html, 'bgcolor="#abcdef"'));
        $box = strrpos($html, 'bgcolor="#abcdef"');
        $this->assertLessThan(strpos($html, 'Will you attend?'), $box);
        $this->assertStringContainsString('padding:0 32px 24px;font-family:Verdana, Geneva, sans-serif', $html);
    }

    public function test_rich_send_still_requires_body(): void
    {
        Queue::fake();

        $this->actingAs($this->admin())->post(route('emails.send'), $this->payload(['layout_mode' => 'rich', 'blocks_json' => null]))
            ->assertSessionHasErrors('body');
        $this->assertSame(0, EmailCampaign::count());
    }

    public function test_rich_send_stores_rich_layout(): void
    {
        Queue::fake();

        $this->actingAs($this->admin())->post(route('emails.send'), $this->payload([
            'layout_mode' => 'rich', 'blocks_json' => null, 'body' => '<p>Hello {name}</p>',
        ]))->assertSessionHasNoErrors();

        $campaign = EmailCampaign::firstOrFail();
        $this->assertSame('rich', $campaign->layout_mode);
        $this->assertNull($campaign->layout_blocks);
        $this->assertStringContainsString('Hello {name}', $campaign->body);
    }

    public function test_compose_lists_system_templates(): void
    {
        $this->actingAs($this->admin())->get(route('emails.compose'))
            ->assertOk()->assertSee('UNDIP Monthly');
    }

    public function test_compose_contains_block_builder_hooks(): void
    {
        $response = $this->actingAs($this->admin())->get(route('emails.compose'))->assertOk();

        $response->assertSee('id="block-builder"', false);
        $response->assertSee('name="layout_mode"', false);
        $response->assertSee('name="blocks_json"', false);
        $response->assertSee('name="style_json"', false);
        $response->assertSee('name="newsletter_template_id"', false);
        $response->assertSee('id="block-template-select"', false);
        $response->assertSee('id="newsletter-blocks-text"', false);
        foreach (['Standar', 'UNDIP Monthly'] as $name) {
            $template = NewsletterTemplate::query()->where('name', $name)->firstOrFail();
            $response->assertSee('<option value="' . $template->id . '" data-system="1">' . $name . '</option>', false);
        }
    }

    public function test_compose_restores_block_mode_from_old_input(): void
    {
        $blocks = json_encode([['type' => 'text', 'text' => 'Restored text']]);

        $this->actingAs($this->admin())
            ->withSession(['_old_input' => ['layout_mode' => 'blocks', 'blocks_json' => $blocks, 'style_json' => '{}']])
            ->get(route('emails.compose'))
            ->assertOk()
            ->assertSee('name="layout_mode" id="layout-mode" value="blocks"', false)
            ->assertSee('Restored text', false);
    }

    public function test_send_blocks_over_limit_or_missing_returns_validation_error(): void
    {
        Queue::fake();
        $tooMany = array_fill(0, 41, ['type' => 'text', 'text' => 'Hello']);

        $this->actingAs($this->admin())->post(route('emails.send'), $this->payload(['blocks_json' => json_encode($tooMany)]))
            ->assertSessionHasErrors('blocks_json');

        $payload = $this->payload();
        unset($payload['blocks_json']);
        $this->actingAs($this->admin())->post(route('emails.send'), $payload)
            ->assertSessionHasErrors('blocks_json');

        $this->assertSame(0, EmailCampaign::count());
        Queue::assertNothingPushed();
    }

    public function test_campaign_page_previews_blocks_campaign_through_blocks_path(): void
    {
        $layout = ['blocks' => $this->blocks(), 'style' => ['font' => 'Georgia', 'page_background' => '#eeeeee']];
        $campaign = EmailCampaign::create([
            'subject' => 'Blocks', 'body' => '<table><tr><td>RENDERED-BODY</td></tr></table>', 'recipient_count' => 0,
            'layout_mode' => 'blocks', 'layout_blocks' => $layout, 'status' => 'completed',
        ]);

        $expected = json_encode([
            'layout_mode' => 'blocks',
            'blocks_json' => json_encode($layout['blocks']),
            'style_json' => json_encode($layout['style']),
        ], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);

        $this->actingAs($this->admin())->get(route('emails.show', $campaign))
            ->assertOk()
            ->assertSee('const previewLayout = ' . $expected . ';', false)
            ->assertDontSee('RENDERED-BODY', false);
    }

    public function test_campaign_page_previews_rich_campaign_unchanged(): void
    {
        $campaign = EmailCampaign::create([
            'subject' => 'Rich', 'body' => '<p>RICH-BODY</p>', 'recipient_count' => 0, 'status' => 'completed',
        ]);

        $this->actingAs($this->admin())->get(route('emails.show', $campaign))
            ->assertOk()
            ->assertSee('const body    = ' . json_encode('<p>RICH-BODY</p>', JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) . ';', false)
            ->assertDontSee('const previewLayout', false);
    }

    public function test_compose_from_blocks_campaign_seeds_rich_editor_with_default_greeting(): void
    {
        $campaign = EmailCampaign::create([
            'subject' => 'Old', 'body' => '<table><tr><td>FLATTENED-BLOCKS</td></tr></table>', 'recipient_count' => 1,
            'layout_mode' => 'blocks', 'layout_blocks' => ['blocks' => $this->blocks(), 'style' => []],
        ]);
        $greeting = '<p>' . e(__('app.newsletter_default_greeting')) . '</p><p><br></p>';

        $this->actingAs($this->admin())->get(route('emails.compose', ['campaign_id' => $campaign->id]))
            ->assertOk()
            ->assertViewHas('initialBody', $greeting);

        $rich = EmailCampaign::create(['subject' => 'Rich', 'body' => '<p>Rich body</p>', 'recipient_count' => 1]);
        $this->actingAs($this->admin())->get(route('emails.compose', ['campaign_id' => $rich->id]))
            ->assertViewHas('initialBody', '<p>Rich body</p>');
    }

    public function test_compose_passes_initial_layout_for_block_campaign(): void
    {
        $template = NewsletterTemplate::query()->where('name', 'Standar')->firstOrFail();
        $campaign = EmailCampaign::create([
            'subject' => 'Old', 'body' => '<table></table>', 'recipient_count' => 1,
            'layout_mode' => 'blocks', 'newsletter_template_id' => $template->id,
            'layout_blocks' => ['blocks' => $this->blocks(), 'style' => ['font' => 'Arial']],
        ]);

        $this->actingAs($this->admin())->get(route('emails.compose', ['campaign_id' => $campaign->id]))
            ->assertOk()
            ->assertViewHas('initialLayout', fn ($layout) => $layout['layout_blocks']['blocks'][0]['type'] === 'header'
                && $layout['newsletter_template_id'] === $template->id);

        $this->actingAs($this->admin())->get(route('emails.compose'))
            ->assertViewHas('initialLayout', null);
    }
}
