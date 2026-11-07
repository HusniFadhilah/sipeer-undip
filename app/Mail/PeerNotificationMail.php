<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Headers;
use Illuminate\Queue\SerializesModels;
use App\Services\EmailBodyFormatter;
use App\Services\NewsletterEmailTemplateSettings;
use App\Services\EmailBodyFormatter;
use App\Services\NewsletterEmailTemplateSettings;

class PeerNotificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $emailSubject;

    public string $emailBody;

    public string $emailBodyText;

    public string $emailBodyText;

    public string $recipientName;

    public array $templateSettings;

    public string $headerHtml;

    public string $footerHtml;

    public string $headerText;

    public string $footerText;

    public string $badgeText;

    public string $greetingText;

    public array $templateSettings;

    public string $headerHtml;

    public string $footerHtml;

    public string $headerText;

    public string $footerText;

    public string $badgeText;

    public string $greetingText;

    /** @var array<int, array{path: string, name: string, mime: ?string}> */
    public array $attachmentFiles;

    public function __construct(
        ?string $emailSubject,
        ?string $emailBody,
        ?string $recipientName = '',
        array $attachmentFiles = [],
        public ?string $fromAddress = null,
        public ?string $fromName = null,
        public ?string $trackingUrl = null,
        public ?string $responseUrl = null,
        public string $responseType = 'none',
        public ?string $responseQuestion = null,
        public array $responseOptions = [],
        public bool $responsePreview = false,
        public string $footerLanguage = 'id',
    ) {
        $this->emailSubject = trim((string) $emailSubject) ?: '(Tanpa Subjek)';
        $this->emailBody = (string) $emailBody;
        $bodyForText = preg_replace('/<img\b[^>]*>/i', '[Gambar]', $this->emailBody) ?? $this->emailBody;
        $withLineBreaks = preg_replace('/<br\s*\/?\s*>/i', "\n", $bodyForText);
        $withLineBreaks = preg_replace('/<\/(?:p|div|li|blockquote|h[1-6])>/i', "\n", $withLineBreaks ?? $bodyForText);
        $plainText = html_entity_decode(strip_tags($withLineBreaks ?? $this->emailBody), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $this->emailBodyText = trim(preg_replace("/\n{3,}/", "\n\n", $plainText) ?? $plainText);
        $bodyForText = preg_replace('/<img\b[^>]*>/i', '[Gambar]', $this->emailBody) ?? $this->emailBody;
        $withLineBreaks = preg_replace('/<br\s*\/?\s*>/i', "\n", $bodyForText);
        $withLineBreaks = preg_replace('/<\/(?:p|div|li|blockquote|h[1-6])>/i', "\n", $withLineBreaks ?? $bodyForText);
        $plainText = html_entity_decode(strip_tags($withLineBreaks ?? $this->emailBody), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $this->emailBodyText = trim(preg_replace("/\n{3,}/", "\n\n", $plainText) ?? $plainText);
        $this->recipientName = trim((string) $recipientName);
        $this->attachmentFiles = $attachmentFiles;
        $this->fromAddress = $fromAddress ?: config('mail.from.address');
        $this->fromName = trim((string) $fromName) ?: config('mail.from.name');

        $this->templateSettings = app(NewsletterEmailTemplateSettings::class)->current();
        $tokens = [
            '{year}' => date('Y'),
            '{from_address}' => htmlspecialchars($this->fromAddress, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'),
            '{name}' => htmlspecialchars($this->recipientName ?: 'Bapak/Ibu', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'),
        ];
        $formatter = app(EmailBodyFormatter::class);
        $this->headerHtml = $formatter->format(strtr($this->templateSettings['header_html'], $tokens));
        $footerLanguage = in_array($this->footerLanguage, ['id', 'en'], true) ? $this->footerLanguage : 'id';
        $this->footerHtml = $formatter->format(strtr($this->templateSettings['footer_html_' . $footerLanguage], $tokens));
        $this->headerText = $formatter->toPlainText($this->headerHtml);
        $this->footerText = $formatter->toPlainText($this->footerHtml);
        $this->badgeText = (string) $this->templateSettings['badge_text'];
        $this->greetingText = strtr((string) $this->templateSettings['greeting_template'], [
            '{name}' => $this->recipientName ?: 'Bapak/Ibu',
        ]);
    }

    public function attachments(): array
    {
        return array_map(
            fn(array $file) => Attachment::fromStorageDisk('local', $file['path'])
                ->as($file['name'])
                ->withMime($file['mime'] ?? 'application/octet-stream'),
            $this->attachmentFiles
        );
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address($this->fromAddress, $this->fromName),
            from: new Address($this->fromAddress, $this->fromName),
            subject: $this->emailSubject,
            replyTo: [new Address($this->fromAddress, $this->fromName)],
            replyTo: [new Address($this->fromAddress, $this->fromName)],
        );
    }

    public function headers(): Headers
    {
        $from = $this->fromAddress;
        $from = $this->fromAddress;

        return new Headers(
            messageId: $this->makeMessageId($from),
            references: [],
            text: [
                'List-Unsubscribe' => "<mailto:{$from}?subject=unsubscribe>",
                'X-Mailer'         => 'SIPEER UNDIP Mailer',
                'Precedence'       => 'bulk',
            ],
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.peer-notification',
            text: 'emails.peer-notification-text',
        );
    }

    private function makeMessageId(?string $from): string
    {
        $domain = 'sipeer.siraga-undip.id';

        if (is_string($from) && filter_var($from, FILTER_VALIDATE_EMAIL)) {
            $domain = substr(strrchr($from, '@'), 1) ?: $domain;
        }

        return bin2hex(random_bytes(16)) . '@' . $domain;
    }
}
