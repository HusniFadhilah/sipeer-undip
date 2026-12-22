<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Headers;
use Illuminate\Queue\SerializesModels;
use App\Services\EmailBodyFormatter;
use App\Services\NewsletterBlockRenderer;
use App\Services\NewsletterEmailTemplateSettings;
use Symfony\Component\Mime\Email;

class PeerNotificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $emailSubject;

    public string $emailBody;

    public string $emailBodyText;

    public string $recipientName;

    public array $templateSettings;

    public string $headerHtml;

    public string $footerHtml;

    public string $headerText;

    public string $footerText;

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
        public string $layoutMode = 'rich',
        public array $blockStyle = [],
    ) {
        $this->emailSubject = trim((string) $emailSubject) ?: '(Tanpa Subjek)';
        $this->emailBody = (string) $emailBody;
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
        $footerLanguage = in_array($this->footerLanguage, ['id', 'en'], true) ? $this->footerLanguage : 'id';
        $this->footerLanguage = $footerLanguage;
        $this->locale($footerLanguage);

        if ($this->layoutMode === 'blocks') {
            // Block layouts bring their own header/footer: no global chrome.
            $this->headerHtml = '';
            $this->footerHtml = '';
            $this->headerText = '';
            $this->footerText = '';
            $this->emailBody = $this->injectResponseBox($this->emailBody);

            return;
        }

        $tokens = [
            '{year}' => date('Y'),
            '{from_address}' => htmlspecialchars($this->fromAddress, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'),
            '{name}' => htmlspecialchars($this->recipientName ?: 'Bapak/Ibu', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'),
        ];
        $formatter = app(EmailBodyFormatter::class);
        $headerHtml = $formatter->format(strtr($this->templateSettings['header_html'], $tokens));
        $headerImageUrl = htmlspecialchars(asset('images/sipeer-email-header.png'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $this->headerHtml = preg_replace_callback(
            '/(\bsrc=["\'])(?:https?:\/\/[^\/"\']+)?\/images\/sipeer-email-header\.png(["\'])/i',
            fn (array $matches) => $matches[1] . $headerImageUrl . $matches[2],
            $headerHtml,
        ) ?? $headerHtml;
        $this->footerHtml = $formatter->format(strtr($this->templateSettings['footer_html_' . $footerLanguage], $tokens));
        $this->headerText = $formatter->toPlainText($this->headerHtml);
        $this->footerText = $formatter->toPlainText($this->footerHtml);
    }

    /**
     * Swap the response marker for the response box (or drop it when responses
     * are off); append the box when responses are on but no marker was placed.
     */
    private function injectResponseBox(string $html): string
    {
        $marker = NewsletterBlockRenderer::RESPONSE_MARKER;
        $box = '';

        if ($this->responseType !== 'none' && ($this->responseUrl || $this->responsePreview)) {
            $previousLocale = app()->getLocale();
            app()->setLocale($this->footerLanguage);
            try {
                $box = $this->wrapResponseBox(view('emails.partials.response-box', [
                    'responseUrl' => $this->responseUrl,
                    'responsePreview' => $this->responsePreview,
                    'responseType' => $this->responseType,
                    'responseQuestion' => $this->responseQuestion,
                    'responseOptions' => $this->responseOptions,
                ])->render());
            } finally {
                app()->setLocale($previousLocale);
            }
        }

        if (str_contains($html, $marker)) {
            return str_replace($marker, $box, $html);
        }

        return $html . $box;
    }

    /**
     * Give the response box the same page/content table as the block segments,
     * whether it replaces the marker or is appended at the end.
     */
    private function wrapResponseBox(string $box): string
    {
        $style = app(NewsletterBlockRenderer::class)->normalizeStyle($this->blockStyle);
        $fontStack = NewsletterEmailTemplateSettings::FONT_FAMILIES[$style['font']];

        return '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" '
            . 'style="background-color:' . $style['page_background'] . ';" bgcolor="' . $style['page_background'] . '">'
            . '<tr><td align="center">'
            . '<table role="presentation" width="690" cellpadding="0" cellspacing="0" border="0" align="center" '
            . 'style="width:100%;max-width:690px;background-color:' . $style['content_background'] . ';">'
            . '<tr><td style="padding:0 32px 24px;font-family:' . e($fontStack) . ';">'
            . $box
            . '</td></tr></table></td></tr></table>';
    }

    public function build(): static
    {
        // Embed at send time so browser previews keep their public image URL.
        return $this->withSymfonyMessage(function (Email $message): void {
            $html = $message->getHtmlBody();
            $imagePath = public_path('images/sipeer-email-header.png');
            $pattern = '/(\bsrc=["\'])(?:https?:\/\/[^\/"\']+)?\/images\/sipeer-email-header\.png(["\'])/i';

            if ($html === null || !is_readable($imagePath) || !preg_match($pattern, $html)) {
                return;
            }

            $message->embedFromPath($imagePath, 'sipeer-email-header.png', 'image/png');
            $message->html(preg_replace($pattern, '$1cid:sipeer-email-header.png$2', $html) ?? $html);
        });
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
            subject: $this->emailSubject,
            replyTo: [new Address($this->fromAddress, $this->fromName)],
        );
    }

    public function headers(): Headers
    {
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
