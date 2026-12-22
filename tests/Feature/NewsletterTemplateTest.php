<?php

namespace Tests\Feature;

use App\Models\EmailCampaign;
use App\Models\NewsletterTemplate;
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
}
