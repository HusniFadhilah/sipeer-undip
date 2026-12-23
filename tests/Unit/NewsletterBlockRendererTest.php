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

    public function test_url_regressions_normalize_to_empty(): void
    {
        $renderer = $this->renderer();
        $bad = [
            'JAVASCRIPT:alert(1)',
            ' javascript:alert(1)',
            '//evil.example/x',
            'data:text/html,x',
            "java\tscript:alert(1)",
            'http://exa mple.com',
        ];

        foreach ($bad as $url) {
            $blocks = $renderer->normalize([['type' => 'button', 'label' => 'Go', 'link' => $url]]);
            $this->assertSame('', $blocks[0]['link'], 'URL should be dropped: ' . json_encode($url));
        }

        $blocks = $renderer->normalize([['type' => 'button', 'label' => 'Go', 'link' => 'https://undip.ac.id/x']]);
        $this->assertSame('https://undip.ac.id/x', $blocks[0]['link']);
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

    /**
     * Each part must be a self-contained fragment: balanced table tags and a
     * DOM round-trip that keeps the same number of tables.
     */
    private function assertBalancedFragment(string $part, string $label): void
    {
        foreach (['table', 'tr', 'td'] as $tag) {
            $open = preg_match_all('/<' . $tag . '\b/i', $part);
            $close = preg_match_all('/<\/' . $tag . '>/i', $part);
            $this->assertSame($open, $close, "Unbalanced <{$tag}> in {$label}");
        }

        $tablesBefore = preg_match_all('/<table\b/i', $part);
        $dom = new \DOMDocument();
        $previous = libxml_use_internal_errors(true);
        $dom->loadHTML('<?xml encoding="utf-8"?><html><body>' . $part . '</body></html>');
        libxml_clear_errors();
        libxml_use_internal_errors($previous);
        $this->assertSame($tablesBefore, $dom->getElementsByTagName('table')->length, "Table structure changed in {$label}");

        // Every content table sits inside a page table: no orphaned rows at top level.
        $body = $dom->getElementsByTagName('body')->item(0);
        foreach ($body->childNodes as $child) {
            if ($child instanceof \DOMElement) {
                $this->assertSame('table', strtolower($child->tagName), "Top-level non-table element in {$label}");
            }
        }
    }

    public function test_seeded_templates_split_into_balanced_segments_around_marker(): void
    {
        $renderer = $this->renderer();

        foreach (\App\Services\NewsletterTemplateDefaults::all() as $template) {
            $html = $renderer->render($renderer->normalize($template['blocks']), $renderer->normalizeStyle($template['style']));
            $parts = explode(NewsletterBlockRenderer::RESPONSE_MARKER, $html);

            $this->assertCount(2, $parts, "{$template['name']} must contain the marker once");
            foreach ($parts as $index => $part) {
                $this->assertNotSame('', trim($part), "{$template['name']} part {$index} empty");
                $this->assertBalancedFragment($part, "{$template['name']} part {$index}");
            }
        }
    }

    public function test_response_block_at_edges_or_absent_emits_no_empty_tables(): void
    {
        $first = $this->renderBlocks([['type' => 'response'], ['type' => 'text', 'text' => 'After']]);
        $this->assertStringStartsWith(NewsletterBlockRenderer::RESPONSE_MARKER, $first);
        [, $after] = explode(NewsletterBlockRenderer::RESPONSE_MARKER, $first);
        $this->assertBalancedFragment($after, 'first:after');
        $this->assertStringContainsString('After', $after);

        $last = $this->renderBlocks([['type' => 'text', 'text' => 'Before'], ['type' => 'response']]);
        $this->assertStringEndsWith(NewsletterBlockRenderer::RESPONSE_MARKER, $last);
        [$before] = explode(NewsletterBlockRenderer::RESPONSE_MARKER, $last);
        $this->assertBalancedFragment($before, 'last:before');

        $absent = $this->renderBlocks([['type' => 'text', 'text' => 'Only']]);
        $this->assertStringNotContainsString(NewsletterBlockRenderer::RESPONSE_MARKER, $absent);
        $this->assertBalancedFragment($absent, 'absent');
        $this->assertSame(1, substr_count($absent, 'max-width:690px'));

        $only = $this->renderBlocks([['type' => 'response']]);
        $this->assertSame(NewsletterBlockRenderer::RESPONSE_MARKER, $only);
    }

    public function test_page_background_wraps_each_segment(): void
    {
        $html = $this->renderBlocks(
            [['type' => 'text', 'text' => 'A'], ['type' => 'response'], ['type' => 'text', 'text' => 'B']],
            ['page_background' => '#EEEEEE', 'content_background' => '#f1f1f1'],
        );

        foreach (explode(NewsletterBlockRenderer::RESPONSE_MARKER, $html) as $part) {
            $this->assertStringStartsWith('<table role="presentation" width="100%"', $part);
            $this->assertStringContainsString('style="background-color:#eeeeee;" bgcolor="#eeeeee"', $part);
            $this->assertStringContainsString('<td align="center">', $part);
            $this->assertStringContainsString('background-color:#f1f1f1;', $part);
        }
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

    public function test_text_block_supports_bold_and_italic_markup(): void
    {
        $html = $this->renderBlocks([
            ['type' => 'text', 'text' => "A **bold** and *italic* and ***both*** word.\n\n**Para** two"],
        ]);

        $this->assertStringContainsString('A <strong>bold</strong> and <em>italic</em> and <strong><em>both</em></strong> word.', $html);
        $this->assertStringContainsString('<strong>Para</strong> two', $html);
    }

    public function test_text_markup_cannot_inject_html_or_attributes(): void
    {
        $html = $this->renderBlocks([
            ['type' => 'text', 'text' => '**<img src=x onerror=alert(1)>** *<script>alert(1)</script>* **" onmouseover="x**'],
        ]);

        $this->assertStringNotContainsString('<img', $html);
        $this->assertStringNotContainsString('<script', $html);
        $this->assertStringContainsString('<strong>&lt;img src=x onerror=alert(1)&gt;</strong>', $html);
        $this->assertStringNotContainsString('<strong>"', $html);
    }

    public function test_text_markup_leaves_stray_asterisks_and_honours_escapes(): void
    {
        $this->assertSame('5 * 3 * 2', NewsletterBlockRenderer::inline('5 * 3 * 2'));
        $this->assertSame('**open', NewsletterBlockRenderer::inline('**open'));
        $this->assertSame('*literal* <em>x</em>', NewsletterBlockRenderer::inline('\\*literal\\* *x*'));
        $this->assertSame('<strong>a <em>b</em> c</strong>', NewsletterBlockRenderer::inline('**a *b* c**'));
    }

    public function test_markup_does_not_apply_to_other_fields(): void
    {
        $html = $this->renderBlocks([
            ['type' => 'featured', 'title' => '**T**', 'summary' => '**S**', 'link' => '', 'button_label' => ''],
            ['type' => 'footer', 'text' => '**F**', 'socials' => []],
        ]);

        $this->assertStringNotContainsString('<strong>', $html);
    }
}
