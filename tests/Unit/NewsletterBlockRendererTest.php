<?php

namespace Tests\Unit;

use App\Services\NewsletterBlockRenderer;
use InvalidArgumentException;
use Tests\TestCase;

class NewsletterBlockRendererTest extends TestCase
{
    private function renderer(): NewsletterBlockRenderer
    {
        return new NewsletterBlockRenderer();
    }

    private function renderBlocks(array $blocks, array $style = []): string
    {
        $renderer = $this->renderer();

        return $renderer->render($renderer->normalize($blocks), $renderer->normalizeStyle($style));
    }

    public function test_script_and_attribute_injection_is_escaped(): void
    {
        $html = $this->renderBlocks([
            ['type' => 'text', 'text' => "<script>alert(1)</script>\n\n\"><img src=x onerror=alert(1)>"],
        ]);

        $this->assertStringNotContainsString('<script', $html);
        $this->assertStringNotContainsString('<img src=x', $html);
        $this->assertDoesNotMatchRegularExpression('/<[^>]*onerror=/i', $html);
        $this->assertStringContainsString('&lt;script&gt;', $html);
    }

    public function test_non_http_urls_are_dropped(): void
    {
        $renderer = $this->renderer();
        $blocks = $renderer->normalize([
            ['type' => 'featured', 'title' => 'T', 'link' => 'javascript:alert(1)'],
            ['type' => 'featured', 'title' => 'U', 'link' => 'https://undip.ac.id/x'],
        ]);

        $this->assertSame('', $blocks[0]['link']);
        $this->assertSame('https://undip.ac.id/x', $blocks[1]['link']);

        $html = $renderer->render($blocks, $renderer->normalizeStyle([]));
        $this->assertStringNotContainsString('javascript:', $html);
        $this->assertStringContainsString('https://undip.ac.id/x', $html);
    }

    public function test_invalid_color_falls_back_to_default(): void
    {
        $blocks = $this->renderer()->normalize([
            ['type' => 'header', 'title' => 'Hi', 'background' => 'red;x'],
        ]);

        $this->assertSame('#123b70', $blocks[0]['background']);
    }

    public function test_normalize_rejects_bad_input(): void
    {
        $cases = [
            'string' => 'abc',
            'empty' => [],
            'too many' => array_fill(0, 41, ['type' => 'divider']),
            'unknown type' => [['type' => 'nope']],
        ];

        foreach ($cases as $label => $input) {
            try {
                $this->renderer()->normalize($input);
                $this->fail("Expected InvalidArgumentException for case: {$label}");
            } catch (InvalidArgumentException $e) {
                $this->assertInstanceOf(InvalidArgumentException::class, $e);
            }
        }
    }

    public function test_grid_is_capped_and_rendered_two_per_row(): void
    {
        $cards = [];
        for ($i = 1; $i <= 14; $i++) {
            $cards[] = ['title' => "Card {$i}", 'summary' => 'S', 'link' => 'https://undip.ac.id/' . $i];
        }

        $renderer = $this->renderer();
        $blocks = $renderer->normalize([['type' => 'grid', 'cards' => $cards]]);
        $this->assertCount(12, $blocks[0]['cards']);

        $html = $renderer->render($blocks, $renderer->normalizeStyle([]));
        $this->assertSame(6, substr_count($html, 'data-grid-row'));
        $this->assertStringContainsString('Card 12', $html);
        $this->assertStringNotContainsString('Card 13', $html);
    }

    public function test_response_block_emits_marker_once(): void
    {
        $renderer = $this->renderer();
        $blocks = $renderer->normalize([
            ['type' => 'text', 'text' => 'Hello'],
            ['type' => 'response'],
            ['type' => 'response'],
        ]);

        $this->assertCount(2, $blocks);
        $this->assertTrue($renderer->hasResponseBlock($blocks));
        $this->assertFalse($renderer->hasResponseBlock([['type' => 'text', 'text' => 'x']]));

        $html = $renderer->render($blocks, $renderer->normalizeStyle([]));
        $this->assertSame(1, substr_count($html, NewsletterBlockRenderer::RESPONSE_MARKER));
        $this->assertSame('<!--sipeer-response-->', NewsletterBlockRenderer::RESPONSE_MARKER);
    }

    public function test_name_token_survives(): void
    {
        $html = $this->renderBlocks([
            ['type' => 'text', 'text' => 'Dear {name}, as {type}'],
        ]);

        $this->assertStringContainsString('Dear {name}, as {type}', $html);
    }

    public function test_style_defaults_and_font_whitelist(): void
    {
        $style = $this->renderer()->normalizeStyle(['font' => 'Comic Sans', 'accent' => 'nope', 'title_color' => '#ABCDEF']);

        $this->assertSame('Arial', $style['font']);
        $this->assertSame('#123b70', $style['accent']);
        $this->assertSame('#abcdef', $style['title_color']);
        foreach (['body_color', 'page_background', 'content_background'] as $key) {
            $this->assertMatchesRegularExpression('/^#[0-9a-f]{6}$/', $style[$key]);
        }
        $this->assertSame('Georgia', $this->renderer()->normalizeStyle(['font' => 'Georgia'])['font']);
    }

    public function test_text_is_split_into_paragraphs_and_limits_apply(): void
    {
        $html = $this->renderBlocks([
            ['type' => 'text', 'text' => "One\n\nTwo\nline"],
        ]);
        $this->assertSame(2, substr_count($html, '<p '));
        $this->assertStringContainsString('Two<br />', $html);

        $blocks = $this->renderer()->normalize([
            ['type' => 'text', 'text' => str_repeat('a', 2500)],
            ['type' => 'featured', 'summary' => str_repeat('b', 1500)],
            ['type' => 'footer', 'socials' => array_fill(0, 10, ['label' => 'X', 'url' => 'http://a.test'])],
        ]);
        $this->assertSame(2000, mb_strlen($blocks[0]['text']));
        $this->assertSame(1000, mb_strlen($blocks[1]['summary']));
        $this->assertCount(8, $blocks[2]['socials']);
    }
}
