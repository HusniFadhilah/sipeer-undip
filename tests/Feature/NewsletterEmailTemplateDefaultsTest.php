<?php

namespace Tests\Feature;

use App\Mail\PeerNotificationMail;
use App\Services\EmailBodyFormatter;
use App\Services\NewsletterEmailTemplateSettings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NewsletterEmailTemplateDefaultsTest extends TestCase
{
    use RefreshDatabase;

    public function test_default_newsletter_template_uses_the_undip_header_and_bilingual_footers(): void
    {
        $settings = app(NewsletterEmailTemplateSettings::class)->current();

        $this->assertStringContainsString('/images/sipeer-email-header.png', $settings['header_html']);
        $this->assertSame(
            'Email ini dikirim secara otomatis oleh Kantor Reputasi - RPGC, Universitas Diponegoro.',
            app(EmailBodyFormatter::class)->toPlainText($settings['footer_html_id']),
        );
        $this->assertSame(
            'This email was sent automatically by Reputation Office - RPGC, Universitas Diponegoro.',
            app(EmailBodyFormatter::class)->toPlainText($settings['footer_html_en']),
        );
    }

    public function test_mail_resolves_the_header_image_to_an_absolute_url_and_uses_selected_footer_language(): void
    {
        $englishMail = new PeerNotificationMail('Subject', 'Body', footerLanguage: 'en');
        $englishHtml = $englishMail->render();

        $this->assertStringContainsString(asset('images/sipeer-email-header.png'), $englishHtml);
        $this->assertStringContainsString('This email was sent automatically by Reputation Office - RPGC, Universitas Diponegoro.', $englishHtml);
        $this->assertStringContainsString('Universitas Diponegoro', $englishMail->headerText);

        $indonesianMail = new PeerNotificationMail('Subject', 'Body', footerLanguage: 'id');
        $this->assertSame(
            'Email ini dikirim secara otomatis oleh Kantor Reputasi - RPGC, Universitas Diponegoro.',
            $indonesianMail->footerText,
        );
    }
}
