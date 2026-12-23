<?php

namespace Tests\Feature;

use App\Models\EmailCampaign;
use App\Models\NewsletterTemplate;
use App\Models\User;
use App\Services\NewsletterBlockRenderer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NewsletterTemplateTest extends TestCase
{
    use RefreshDatabase;

    public function test_system_templates_are_seeded_and_valid(): void
    {
        $renderer = app(NewsletterBlockRenderer::class);

        foreach (['Standar', 'UNDIP Monthly', 'Season\'s Greetings'] as $name) {
            $template = NewsletterTemplate::query()->where('name', $name)->first();

            $this->assertNotNull($template, "Template $name missing.");
            $this->assertTrue($template->is_system);
            $this->assertSame($template->blocks, $renderer->normalize($template->blocks));
            $this->assertIsString($renderer->render($template->blocks, $template->style));
        }

        $undip = NewsletterTemplate::query()->where('name', 'UNDIP Monthly')->firstOrFail();
        $html = $renderer->render($undip->blocks, $undip->style);
        $this->assertStringContainsString('Embrace the World with Knowledge', $html);
        $this->assertStringContainsString(NewsletterBlockRenderer::RESPONSE_MARKER, $html);
        $this->assertSame(['Season\'s Greetings', 'Standar', 'UNDIP Monthly'], NewsletterTemplate::query()->ordered()->pluck('name')->all());
    }

    public function test_seasons_greetings_template_has_banner_headline_message_and_footer(): void
    {
        $renderer = app(NewsletterBlockRenderer::class);
        $template = NewsletterTemplate::query()->where('name', 'Season\'s Greetings')->firstOrFail();
        $html = $renderer->render($template->blocks, $template->style);

        $this->assertStringContainsString('HNY-2027.jpeg', $html);
        $this->assertStringContainsString('Season’s Greetings from Universitas Diponegoro', $html);
        $this->assertStringContainsString('Muladi Dome', $html);
        $this->assertStringContainsString('www.undip.ac.id', $html);
        $this->assertStringContainsString('https://www.instagram.com/undip.official/', $html);
        $this->assertSame(1, substr_count($html, NewsletterBlockRenderer::RESPONSE_MARKER));
        $this->assertSame('#aa961e', $template->style['title_color']);
    }

    public function test_seasons_greetings_migration_is_insert_only_and_idempotent(): void
    {
        $migration = require database_path('migrations/2026_12_23_000001_add_seasons_greetings_template.php');
        $template = NewsletterTemplate::query()->where('name', 'Season\'s Greetings')->firstOrFail();
        $template->update(['blocks' => [['type' => 'divider']]]);

        $migration->up();
        $this->assertSame(1, NewsletterTemplate::query()->where('name', 'Season\'s Greetings')->count());
        $this->assertSame([['type' => 'divider']], $template->fresh()->blocks, 'existing row must not be overwritten');

        $template->delete();
        $migration->up();
        $restored = NewsletterTemplate::query()->where('name', 'Season\'s Greetings')->firstOrFail();
        $this->assertTrue($restored->is_system);
        $this->assertSame(1, NewsletterTemplate::query()->where('name', 'Season\'s Greetings')->count());
    }

    public function test_seasons_greetings_renders_emphasis_and_format_migration_is_safe(): void
    {
        $migration = require database_path('migrations/2026_12_23_000002_format_seasons_greetings_template.php');
        $migration->up(); // databases seeded before the markup existed get it here; a no-op otherwise

        $renderer = app(NewsletterBlockRenderer::class);
        $template = NewsletterTemplate::query()->where('name', 'Season\'s Greetings')->firstOrFail();
        $html = $renderer->render($template->blocks, $template->style);
        $this->assertStringContainsString('<em>besek</em>', $html);
        $this->assertStringContainsString('<strong>Universitas Diponegoro (UNDIP)</strong>', $html);

        // Old plain-text seed gets formatted, and nothing else in the row changes.
        $blocks = $template->blocks;
        $plain = str_replace('*', '', $blocks[2]['text']);
        $blocks[2]['text'] = $plain;
        $template->update(['blocks' => $blocks]);
        $migration->up();
        $fresh = $template->fresh();
        $this->assertStringContainsString('*besek*', $fresh->blocks[2]['text']);
        $this->assertSame($blocks[0], $fresh->blocks[0]);
        $this->assertSame($blocks[4], $fresh->blocks[4]);

        // Already-formatted or customised text is left alone.
        $blocks = $fresh->blocks;
        $blocks[2]['text'] = 'My *own* text';
        $template->update(['blocks' => $blocks]);
        $migration->up();
        $this->assertSame('My *own* text', $template->fresh()->blocks[2]['text']);
    }

    public function test_campaign_layout_defaults_to_rich(): void
    {
        $campaign = EmailCampaign::create(['subject' => 'Hello', 'body' => 'Body', 'recipient_count' => 1]);

        $campaign = $campaign->fresh();
        $this->assertSame('rich', $campaign->layout_mode);
        $this->assertNull($campaign->newsletter_template_id);
        $this->assertNull($campaign->layout_blocks);
    }

    private function admin(): User
    {
        return User::factory()->create(['role' => 'super_admin', 'is_active' => true]);
    }

    public function test_store_template_requires_unique_name_and_saves_normalized_blocks(): void
    {
        $admin = $this->admin();
        $payload = [
            'name' => 'My Layout',
            'blocks_json' => json_encode([['type' => 'header', 'title' => 'Hi'], ['type' => 'response'], ['type' => 'response']]),
            'style_json' => json_encode(['font' => 'Georgia', 'header_background' => 'not-a-color']),
        ];

        $response = $this->actingAs($admin)->postJson(route('emails.templates.store'), $payload)->assertCreated();
        $template = NewsletterTemplate::query()->where('name', 'My Layout')->firstOrFail();
        $response->assertJson(['id' => $template->id, 'name' => 'My Layout']);
        // The client keeps the server-normalized copy (deduped response block, validated style).
        $this->assertSame($template->blocks, $response->json('blocks'));
        $this->assertSame($template->style, $response->json('style'));
        $this->assertFalse($template->is_system);
        $this->assertSame($admin->id, $template->created_by);
        $this->assertSame(['header', 'response'], array_column($template->blocks, 'type'));
        $this->assertSame(app(NewsletterBlockRenderer::class)->normalizeStyle($payload['style_json'] ? json_decode($payload['style_json'], true) : []), $template->style);

        $this->actingAs($admin)->postJson(route('emails.templates.store'), $payload)
            ->assertStatus(422)->assertJsonValidationErrors('name');

        $this->actingAs($admin)->postJson(route('emails.templates.store'), ['name' => 'Bad', 'blocks_json' => '{bad', 'style_json' => '{}'])
            ->assertStatus(422)->assertJsonStructure(['error']);
        $this->assertNull(NewsletterTemplate::query()->where('name', 'Bad')->first());
    }

    public function test_destroy_blocks_system_template_but_allows_custom(): void
    {
        $admin = $this->admin();
        $system = NewsletterTemplate::query()->where('is_system', true)->firstOrFail();
        $custom = NewsletterTemplate::create(['name' => 'Custom', 'blocks' => [['type' => 'divider']], 'style' => [], 'is_system' => false]);

        $this->actingAs($admin)->deleteJson(route('emails.templates.destroy', $system))->assertForbidden();
        $this->assertNotNull(NewsletterTemplate::find($system->id));

        $this->actingAs($admin)->deleteJson(route('emails.templates.destroy', $custom))->assertOk()->assertJson(['ok' => true]);
        $this->assertNull(NewsletterTemplate::find($custom->id));
    }

    public function test_template_routes_forbidden_for_faculty_role(): void
    {
        $faculty = User::factory()->create(['role' => 'faculty', 'is_active' => true]);
        $custom = NewsletterTemplate::create(['name' => 'Custom', 'blocks' => [['type' => 'divider']], 'style' => [], 'is_system' => false]);

        $this->actingAs($faculty)->postJson(route('emails.templates.store'), [
            'name' => 'X', 'blocks_json' => json_encode([['type' => 'divider']]), 'style_json' => '{}',
        ])->assertForbidden();
        $this->actingAs($faculty)->deleteJson(route('emails.templates.destroy', $custom))->assertForbidden();
        $this->assertNotNull(NewsletterTemplate::find($custom->id));
    }

    public function test_deleting_template_keeps_campaign_layout(): void
    {
        $template = NewsletterTemplate::create(['name' => 'Custom', 'blocks' => [['type' => 'divider']], 'style' => [], 'is_system' => false]);
        $layout = ['blocks' => [['type' => 'divider']], 'style' => ['font' => 'Arial']];
        $campaign = EmailCampaign::create([
            'subject' => 'S', 'body' => '<table></table>', 'recipient_count' => 1,
            'layout_mode' => 'blocks', 'newsletter_template_id' => $template->id, 'layout_blocks' => $layout,
        ]);

        $this->actingAs($this->admin())->deleteJson(route('emails.templates.destroy', $template))->assertOk();

        $campaign = $campaign->fresh();
        $this->assertNull($campaign->newsletter_template_id);
        $this->assertSame('blocks', $campaign->layout_mode);
        $this->assertSame($layout, $campaign->layout_blocks);
    }
}
