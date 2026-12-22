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

        foreach (['Standar', 'UNDIP Monthly'] as $name) {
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
        $this->assertSame(['Standar', 'UNDIP Monthly'], NewsletterTemplate::query()->ordered()->pluck('name')->all());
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
