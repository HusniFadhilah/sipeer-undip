<?php

namespace App\Http\Controllers;

use App\Services\AuditLogService;
use App\Services\EmailBodyFormatter;
use App\Services\NewsletterEmailTemplateSettings;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class NewsletterEmailTemplateController extends Controller
{
    public function edit(NewsletterEmailTemplateSettings $settings): View
    {
        return view('admin.newsletter-email-template.edit', [
            'templateSettings' => $settings->current(),
            'fontFamilies' => NewsletterEmailTemplateSettings::FONT_FAMILIES,
            'bodyMaxMin' => NewsletterEmailTemplateSettings::MIN_BODY_MAX_CHARS,
            'bodyMaxMax' => NewsletterEmailTemplateSettings::MAX_BODY_MAX_CHARS,
        ]);
    }

    public function update(
        Request $request,
        NewsletterEmailTemplateSettings $settings,
        EmailBodyFormatter $formatter,
    ): RedirectResponse {
        $data = $request->validate([
            'header_html' => ['nullable', 'string', 'max:30000'],
            'footer_html_id' => ['nullable', 'string', 'max:30000'],
            'footer_html_en' => ['nullable', 'string', 'max:30000'],
            'header_background' => ['required', 'regex:/\A#[0-9a-fA-F]{6}\z/'],
            'header_text_color' => ['required', 'regex:/\A#[0-9a-fA-F]{6}\z/'],
            'accent_color' => ['required', 'regex:/\A#[0-9a-fA-F]{6}\z/'],
            'body_font_family' => ['required', Rule::in(array_keys(NewsletterEmailTemplateSettings::FONT_FAMILIES))],
            'body_font_size' => ['required', 'integer', 'between:10,24'],
            'body_text_color' => ['required', 'regex:/\A#[0-9a-fA-F]{6}\z/'],
            'footer_background' => ['required', 'regex:/\A#[0-9a-fA-F]{6}\z/'],
            'footer_text_color' => ['required', 'regex:/\A#[0-9a-fA-F]{6}\z/'],
            'footer_font_size' => ['required', 'integer', 'between:8,20'],
            'body_max_chars' => ['required', 'integer', 'between:' . NewsletterEmailTemplateSettings::MIN_BODY_MAX_CHARS . ',' . NewsletterEmailTemplateSettings::MAX_BODY_MAX_CHARS],
        ]);

        $data['header_html'] = $formatter->format((string) ($data['header_html'] ?? ''));
        $data['footer_html_id'] = $formatter->format((string) ($data['footer_html_id'] ?? ''));
        $data['footer_html_en'] = $formatter->format((string) ($data['footer_html_en'] ?? ''));

        DB::transaction(function () use ($settings, $data) {
            $settings->save($data);
            AuditLogService::log('update_newsletter_email_template', 'AppSetting', null, [
                'body_font_family' => $data['body_font_family'],
                'body_font_size' => (int) $data['body_font_size'],
                'body_max_chars' => (int) $data['body_max_chars'],
                'header_html_updated' => true,
                'footer_html_id_updated' => true,
                'footer_html_en_updated' => true,
            ]);
        });

        return redirect()->route('newsletter-email-template.edit')->with('success', __('newsletter_template.saved'));
    }
}
