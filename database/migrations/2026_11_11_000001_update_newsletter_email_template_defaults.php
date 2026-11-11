<?php

use App\Services\NewsletterEmailTemplateSettings;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const KEY_PREFIX = 'newsletter_email_template_';

    public function up(): void
    {
        $this->replaceDefaults([
            'header_html' => [
                '<p style="margin:0;font-size:18px;font-weight:bold">SIPEER UNDIP</p><p style="margin:3px 0 0;font-size:11px;color:#dbeafe">Sistem Informasi Academic &amp; Employer Peer - Universitas Diponegoro</p>',
                NewsletterEmailTemplateSettings::DEFAULT_HEADER_HTML,
            ],
            'footer_html_id' => [
                '<p>Email ini dikirim secara otomatis oleh Directorate of Reputation, Partnerships, and Global Connectivity Universitas Diponegoro (UNDIP)</p>',
                NewsletterEmailTemplateSettings::DEFAULT_FOOTER_HTML_ID,
            ],
            'footer_html_en' => [
                '<p>This email is sent automatically by the Directorate of Reputation, Partnerships, and Global Connectivity, Universitas Diponegoro (UNDIP).</p>',
                NewsletterEmailTemplateSettings::DEFAULT_FOOTER_HTML_EN,
            ],
        ]);
    }

    public function down(): void
    {
        $this->replaceDefaults([
            'header_html' => [
                NewsletterEmailTemplateSettings::DEFAULT_HEADER_HTML,
                '<p style="margin:0;font-size:18px;font-weight:bold">SIPEER UNDIP</p><p style="margin:3px 0 0;font-size:11px;color:#dbeafe">Sistem Informasi Academic &amp; Employer Peer - Universitas Diponegoro</p>',
            ],
            'footer_html_id' => [
                NewsletterEmailTemplateSettings::DEFAULT_FOOTER_HTML_ID,
                '<p>Email ini dikirim secara otomatis oleh Directorate of Reputation, Partnerships, and Global Connectivity Universitas Diponegoro (UNDIP)</p>',
            ],
            'footer_html_en' => [
                NewsletterEmailTemplateSettings::DEFAULT_FOOTER_HTML_EN,
                '<p>This email is sent automatically by the Directorate of Reputation, Partnerships, and Global Connectivity, Universitas Diponegoro (UNDIP).</p>',
            ],
        ]);
    }

    private function replaceDefaults(array $values): void
    {
        foreach ($values as $key => [$oldValue, $newValue]) {
            DB::table('app_settings')
                ->where('key', self::KEY_PREFIX . $key)
                ->where('value', $oldValue)
                ->update(['value' => $newValue]);
        }
    }
};
