<?php

namespace App\Services;

use InvalidArgumentException;

class NewsletterBlockRenderer
{
    public const RESPONSE_MARKER = '<!--sipeer-response-->';

    private const TYPES = ['header', 'text', 'image', 'featured', 'grid', 'button', 'divider', 'footer', 'response'];

    private const MAX_BLOCKS = 40;

    private const MAX_CARDS = 12;

    private const MAX_SOCIALS = 8;

    private const MAX_TEXT = 2000;

    private const MAX_SUMMARY = 1000;

    private const MAX_SHORT = 200;

    private const MAX_URL = 2048;

    private const DEFAULT_HEADER_BG = '#123b70';

    private const DEFAULT_BUTTON_BG = '#123b70';

    private const DEFAULT_FOOTER_BG = '#14345f';

    private const STYLE_DEFAULTS = [
        'accent' => '#123b70',
        'title_color' => '#123b70',
        'body_color' => '#334155',
        'page_background' => '#f1f5f9',
        'content_background' => '#ffffff',
    ];

    public function normalize(mixed $blocks): array
    {
        if (! is_array($blocks)) {
            throw new InvalidArgumentException('Blocks must be an array.');
        }

        $blocks = array_values($blocks);
        if ($blocks === []) {
            throw new InvalidArgumentException('At least one block is required.');
        }
        if (count($blocks) > self::MAX_BLOCKS) {
            throw new InvalidArgumentException('Too many blocks (max ' . self::MAX_BLOCKS . ').');
        }

        $clean = [];
        $hasResponse = false;
        foreach ($blocks as $block) {
            if (! is_array($block) || ! is_string($block['type'] ?? null) || ! in_array($block['type'], self::TYPES, true)) {
                throw new InvalidArgumentException('Unknown block type.');
            }

            if ($block['type'] === 'response') {
                if ($hasResponse) {
                    continue;
                }
                $hasResponse = true;
            }

            $clean[] = $this->normalizeBlock($block);
        }

        return $clean;
    }

    public function normalizeStyle(mixed $style): array
    {
        $style = is_array($style) ? $style : [];

        $result = [];
        foreach (self::STYLE_DEFAULTS as $key => $default) {
            $result[$key] = $this->color($style[$key] ?? null, $default);
        }

        $font = $style['font'] ?? null;
        $result['font'] = is_string($font) && array_key_exists($font, NewsletterEmailTemplateSettings::FONT_FAMILIES)
            ? $font
            : 'Arial';

        return $result;
    }

    public function render(array $blocks, array $style): string
    {
        $style = $this->normalizeStyle($style);
        $fontStack = NewsletterEmailTemplateSettings::FONT_FAMILIES[$style['font']];

        // Each segment is a self-contained page table + content table. The response
        // marker sits between segments at the top level of the document, so every
        // part on either side of it is balanced HTML (it is translated separately).
        $open = '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" '
            . 'style="background-color:' . $style['page_background'] . ';" bgcolor="' . $style['page_background'] . '">'
            . '<tr><td align="center">'
            . '<table role="presentation" width="690" cellpadding="0" cellspacing="0" border="0" align="center" '
            . 'style="width:100%;max-width:690px;background-color:' . $style['content_background'] . ';font-family:' . e($fontStack) . ';">';
        $close = '</table></td></tr></table>';

        $html = '';
        $rows = '';
        foreach ($blocks as $block) {
            $type = $block['type'] ?? '';
            if (! in_array($type, self::TYPES, true)) {
                continue;
            }

            if ($type === 'response') {
                $html .= ($rows !== '' ? $open . $rows . $close : '') . self::RESPONSE_MARKER;
                $rows = '';

                continue;
            }

            $rows .= '<tr><td style="padding:0;">'
                . view('emails.blocks.' . $type, [
                    'b' => $block,
                    's' => $style,
                    'font' => $fontStack,
                ])->render()
                . '</td></tr>';
        }

        return $html . ($rows !== '' ? $open . $rows . $close : '');
    }

    /**
     * Escape text, then apply the tiny inline markup the Text block supports:
     * ***bold italic***, **bold**, *italic*. A backslash escapes an asterisk (\*).
     * Escaping runs first, so the only tags that can appear are the ones added here.
     */
    public static function inline(string $text): string
    {
        $html = e($text);
        $html = str_replace('\*', "\x01", $html);

        $html = preg_replace('/\*\*\*(?=\S)(.+?)(?<=\S)\*\*\*/u', '<strong><em>$1</em></strong>', $html) ?? $html;
        $html = preg_replace('/\*\*(?=\S)(.+?)(?<=\S)\*\*/u', '<strong>$1</strong>', $html) ?? $html;
        $html = preg_replace('/(?<!\*)\*(?![\s*])(.+?)(?<![\s*])\*(?!\*)/u', '<em>$1</em>', $html) ?? $html;

        return str_replace("\x01", '*', $html);
    }

    public function hasResponseBlock(array $blocks): bool
    {
        foreach ($blocks as $block) {
            if (is_array($block) && ($block['type'] ?? null) === 'response') {
                return true;
            }
        }

        return false;
    }

    private function normalizeBlock(array $block): array
    {
        $type = $block['type'];

        return match ($type) {
            'header' => [
                'type' => $type,
                'logo_url' => $this->url($block['logo_url'] ?? null),
                'title' => $this->string($block['title'] ?? null, self::MAX_SHORT),
                'subtitle' => $this->string($block['subtitle'] ?? null, self::MAX_SHORT),
                'edition' => $this->string($block['edition'] ?? null, self::MAX_SHORT),
                'background' => $this->color($block['background'] ?? null, self::DEFAULT_HEADER_BG),
            ],
            'text' => [
                'type' => $type,
                'text' => $this->string($block['text'] ?? null, self::MAX_TEXT, true),
            ],
            'image' => [
                'type' => $type,
                'url' => $this->url($block['url'] ?? null),
                'alt' => $this->string($block['alt'] ?? null, self::MAX_SHORT),
                'link' => $this->url($block['link'] ?? null),
            ],
            'featured' => [
                'type' => $type,
                'image_url' => $this->url($block['image_url'] ?? null),
                'title' => $this->string($block['title'] ?? null, self::MAX_SHORT),
                'summary' => $this->string($block['summary'] ?? null, self::MAX_SUMMARY, true),
                'link' => $this->url($block['link'] ?? null),
                'button_label' => $this->string($block['button_label'] ?? null, self::MAX_SHORT),
            ],
            'grid' => [
                'type' => $type,
                'cards' => $this->cards($block['cards'] ?? null),
            ],
            'button' => [
                'type' => $type,
                'label' => $this->string($block['label'] ?? null, self::MAX_SHORT),
                'link' => $this->url($block['link'] ?? null),
                'background' => $this->color($block['background'] ?? null, self::DEFAULT_BUTTON_BG),
            ],
            'footer' => [
                'type' => $type,
                'text' => $this->string($block['text'] ?? null, self::MAX_TEXT, true),
                'socials' => $this->socials($block['socials'] ?? null),
                'background' => $this->color($block['background'] ?? null, self::DEFAULT_FOOTER_BG),
            ],
            default => ['type' => $type],
        };
    }

    private function cards(mixed $cards): array
    {
        if (! is_array($cards)) {
            return [];
        }

        $clean = [];
        foreach ($cards as $card) {
            if (! is_array($card)) {
                continue;
            }
            $clean[] = [
                'image_url' => $this->url($card['image_url'] ?? null),
                'title' => $this->string($card['title'] ?? null, self::MAX_SHORT),
                'summary' => $this->string($card['summary'] ?? null, self::MAX_SUMMARY, true),
                'link' => $this->url($card['link'] ?? null),
                'link_label' => $this->string($card['link_label'] ?? null, self::MAX_SHORT),
            ];
            if (count($clean) >= self::MAX_CARDS) {
                break;
            }
        }

        return $clean;
    }

    private function socials(mixed $socials): array
    {
        if (! is_array($socials)) {
            return [];
        }

        $clean = [];
        foreach ($socials as $social) {
            if (! is_array($social)) {
                continue;
            }
            $clean[] = [
                'label' => $this->string($social['label'] ?? null, self::MAX_SHORT),
                'url' => $this->url($social['url'] ?? null),
            ];
            if (count($clean) >= self::MAX_SOCIALS) {
                break;
            }
        }

        return $clean;
    }

    private function string(mixed $value, int $max, bool $multiline = false): string
    {
        if (! is_string($value) && ! is_numeric($value)) {
            return '';
        }

        $value = (string) $value;
        $pattern = $multiline ? '/[^\P{C}\n\r\t]/u' : '/\p{C}/u';
        $value = preg_replace($pattern, '', $value) ?? '';
        if ($multiline) {
            $value = str_replace("\r\n", "\n", $value);
            $value = str_replace("\r", "\n", $value);
        }

        return mb_substr(trim($value), 0, $max);
    }

    private function url(mixed $value): string
    {
        if (! is_string($value)) {
            return '';
        }

        $value = trim($value);
        if ($value === '' || strlen($value) > self::MAX_URL || preg_match('/[\s\p{C}]/u', $value)) {
            return '';
        }

        $scheme = strtolower((string) parse_url($value, PHP_URL_SCHEME));
        if (! in_array($scheme, ['http', 'https'], true)) {
            return '';
        }

        return filter_var($value, FILTER_VALIDATE_URL) === false ? '' : $value;
    }

    private function color(mixed $value, string $default): string
    {
        if (is_string($value) && preg_match('/^#[0-9a-fA-F]{6}$/', trim($value))) {
            return strtolower(trim($value));
        }

        return $default;
    }
}
