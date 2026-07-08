<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Headers;
use Illuminate\Queue\SerializesModels;

class PeerNotificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $emailSubject;

    public string $emailBody;

    public string $recipientName;

    /** @var array<int, array{path: string, name: string, mime: ?string}> */
    public array $attachmentFiles;

    public function __construct(
        ?string $emailSubject,
        ?string $emailBody,
        ?string $recipientName = '',
        array $attachmentFiles = [],
    ) {
        $this->emailSubject = trim((string) $emailSubject) ?: '(Tanpa Subjek)';
        $this->emailBody = (string) $emailBody;
        $this->recipientName = trim((string) $recipientName);
        $this->attachmentFiles = $attachmentFiles;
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
            subject: $this->emailSubject,
            replyTo: [config('mail.from.address')],
        );
    }

    public function headers(): Headers
    {
        $from = config('mail.from.address');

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
