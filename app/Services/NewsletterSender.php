<?php

namespace App\Services;

use RuntimeException;

class NewsletterSender
{
    /** @return array{mailer: string, address: string, name: string} */
    public function resolve(?string $peerType, ?string $fromName = null): array
    {
        $account = config('newsletter.senders.' . $peerType, []);
        $enabled = (bool) ($account['enabled'] ?? false);
        $mailer = $enabled ? ($account['mailer'] ?? '') : config('mail.default');
        $address = $enabled ? ($account['address'] ?? '') : config('mail.from.address');
        $name = trim((string) $fromName) ?: ($enabled ? ($account['name'] ?? '') : config('mail.from.name'));

        if (!$mailer || !filter_var($address, FILTER_VALIDATE_EMAIL) || preg_match('/[\r\n]/', (string) $name)) {
            throw new RuntimeException('Newsletter sender configuration is incomplete.');
        }

        $transport = config('mail.mailers.' . $mailer);
        if (!is_array($transport)) {
            throw new RuntimeException('Newsletter mailer is not configured.');
        }
        if ($enabled && ($transport['transport'] ?? '') === 'smtp') {
            foreach (['host', 'username', 'password'] as $field) {
                if (trim((string) ($transport[$field] ?? '')) === '') {
                    throw new RuntimeException('Newsletter SMTP account configuration is incomplete.');
                }
            }
        }

        return ['mailer' => $mailer, 'address' => $address, 'name' => (string) $name];
    }

    public function addresses(): array
    {
        return collect(config('newsletter.senders', []))->mapWithKeys(
            fn (array $account, string $type) => [$type => $account['enabled'] ? $account['address'] : config('mail.from.address')]
        )->all();
    }
}
