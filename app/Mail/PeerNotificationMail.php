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

class PeerNotificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $emailSubject;

    public string $emailBody;

    public string $emailBodyText;

    public string $recipientName;

    /** @var array<int, array{path: string, name: string, mime: ?string}> */
    public array $attachmentFiles;

    public function __construct(
        ?string $emailSubject,
        ?string $emailBody,
        ?string $recipientName = '',
        array $attachmentFiles = [],
        public ?string $fromAddress = null,
        public ?string $fromName = null,
    ) {
        $this->emailSubject = trim((string) $emailSubject) ?: '(Tanpa Subjek)';
        $this->emailBody = (string) $emailBody;
        $withLineBreaks = preg_replace('/<br\s*\/?\s*>/i', "\n", $this->emailBody);
        $withLineBreaks = preg_replace('/<\/(?:p|div|li|blockquote)>/i', "\n", $withLineBreaks ?? $this->emailBody);
        $plainText = html_entity_decode(strip_tags($withLineBreaks ?? $this->emailBody), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $this->emailBodyText = trim(preg_replace("/\n{3,}/", "\n\n", $plainText) ?? $plainText);
        $this->recipientName = trim((string) $recipientName);
        $this->attachmentFiles = $attachmentFiles;
        $this->fromAddress = $fromAddress ?: config('mail.from.address');
        $this->fromName = trim((string) $fromName) ?: config('mail.from.name');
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
