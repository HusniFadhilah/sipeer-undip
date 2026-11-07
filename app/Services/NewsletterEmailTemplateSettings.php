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

    private const DEFAULTS = [
        'badge_text' => 'Pesan dari SIPEER UNDIP',
        'greeting_template' => 'Yth. {name},',
        'header_html' => '<p style="margin:0;font-size:18px;font-weight:bold">SIPEER UNDIP</p><p style="margin:3px 0 0;font-size:11px;color:#dbeafe">Sistem Informasi Academic &amp; Employer Peer - Universitas Diponegoro</p>',
        'footer_html' => '<p>Email ini dikirim secara otomatis melalui sistem SIPEER UNDIP.<br>Mohon tidak membalas email ini langsung.</p><p>&copy; {year} SIPEER - Sistem Informasi Academic &amp; Employer Peer<br>Universitas Diponegoro &bull; {from_address}</p>',
        'header_background' => '#002060',
        'header_text_color' => '#ffffff',
        'accent_color' => '#F37021',
        'body_font_family' => 'Arial',
        'body_font_size' => '14',
        'body_text_color' => '#475569',
        'greeting_font_size' => '15',
        'footer_background' => '#f8fafc',
        'footer_text_color' => '#94a3b8',
        'footer_font_size' => '11',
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
        $settings['footer_html'] = $formatter->format((string) $settings['footer_html']);
        $settings['body_font_stack'] = self::FONT_FAMILIES[$settings['body_font_family']] ?? self::FONT_FAMILIES['Arial'];

        return $settings;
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
