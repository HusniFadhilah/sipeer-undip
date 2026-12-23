<?php

namespace App\Services;

use App\Models\AppSetting;

class NewsletterEmailTemplateSettings
{
    public const FONT_FAMILIES = [
        'Arial' => 'Arial, Helvetica, sans-serif',
        'Georgia' => 'Georgia, serif',
        'Times New Roman' => 'Times New Roman, serif',
        'Tahoma' => 'Tahoma, Geneva, sans-serif',
        'Verdana' => 'Verdana, Geneva, sans-serif',
    ];

    private const KEY_PREFIX = 'newsletter_email_template_';

    public const DEFAULT_BODY_MAX_CHARS = 100000;

    public const MIN_BODY_MAX_CHARS = 1000;

    public const MAX_BODY_MAX_CHARS = 1000000;

    public const DEFAULT_HEADER_HTML = '<p><img src="/images/sipeer-email-header.png" width="620" alt="Universitas Diponegoro"></p>';

    public const DEFAULT_FOOTER_HTML_ID = '<p>Email ini dikirim secara otomatis oleh Kantor Reputasi - RPGC, Universitas Diponegoro.</p>';

    public const DEFAULT_FOOTER_HTML_EN = '<p>This email was sent automatically by Reputation Office - RPGC, Universitas Diponegoro.</p>';

    private const DEFAULTS = [
        'header_html' => self::DEFAULT_HEADER_HTML,
        'footer_html_id' => self::DEFAULT_FOOTER_HTML_ID,
        'footer_html_en' => self::DEFAULT_FOOTER_HTML_EN,
        'header_background' => '#002060',
        'header_text_color' => '#ffffff',
        'accent_color' => '#F37021',
        'body_font_family' => 'Arial',
        'body_font_size' => '14',
        'body_text_color' => '#475569',
        'footer_background' => '#f8fafc',
        'footer_text_color' => '#94a3b8',
        'footer_font_size' => '11',
        // Concatenation, not a (string) cast: casts are not allowed in constant expressions before PHP 8.5.
        'body_max_chars' => '' . self::DEFAULT_BODY_MAX_CHARS,
    ];

    public function current(): array
    {
        $keys = collect(array_keys(self::DEFAULTS))
            ->map(fn (string $key) => self::KEY_PREFIX . $key)
            ->all();
        $stored = AppSetting::query()->whereIn('key', $keys)->pluck('value', 'key');

        $settings = [];
        foreach (self::DEFAULTS as $key => $default) {
            $settings[$key] = $stored[self::KEY_PREFIX . $key] ?? $default;
        }

        $formatter = app(EmailBodyFormatter::class);
        $settings['header_html'] = $formatter->format((string) $settings['header_html']);
        $settings['footer_html_id'] = $formatter->format((string) $settings['footer_html_id']);
        $settings['footer_html_en'] = $formatter->format((string) $settings['footer_html_en']);
        $settings['body_font_stack'] = self::FONT_FAMILIES[$settings['body_font_family']] ?? self::FONT_FAMILIES['Arial'];

        return $settings;
    }

    /**
     * Maximum characters (HTML included) of a free-text newsletter body.
     * Super Admin configurable; falls back to the default when unset or out of range.
     */
    public function bodyMaxChars(): int
    {
        $value = (int) AppSetting::get(self::KEY_PREFIX . 'body_max_chars', (string) self::DEFAULT_BODY_MAX_CHARS);

        return $value >= self::MIN_BODY_MAX_CHARS && $value <= self::MAX_BODY_MAX_CHARS
            ? $value
            : self::DEFAULT_BODY_MAX_CHARS;
    }

    public function save(array $settings): void
    {
        foreach (self::DEFAULTS as $key => $default) {
            if (array_key_exists($key, $settings)) {
                AppSetting::set(self::KEY_PREFIX . $key, (string) $settings[$key]);
            }
        }
    }
}
