<?php

namespace App\Services;

use App\Models\AppSetting;
use App\Models\NewsletterSenderAccount;
use RuntimeException;

class NewsletterSender
{
    /** @return array{mailer: string, address: string, name: string, account_id: ?int} */
    public function resolve(?string $peerType, ?string $fromName = null, ?int $accountId = null): array
    {
        $accountId ??= (int) AppSetting::get('newsletter_sender_' . $peerType . '_id') ?: null;
        if ($accountId !== null) {
            $saved = NewsletterSenderAccount::find($accountId);
            if (!$saved || !$saved->is_active) {
                throw new RuntimeException('Newsletter sender account is unavailable.');
            }
            $mailer = 'newsletter_account_' . $saved->id;
            config(['mail.mailers.' . $mailer => $saved->transportConfig()]);

            return ['mailer' => $mailer, 'address' => $saved->from_address,
                'name' => trim((string) $fromName) ?: $saved->from_name, 'account_id' => $saved->id];
        }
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

        return ['mailer' => $mailer, 'address' => $address, 'name' => (string) $name, 'account_id' => null];
    }

    public function addresses(): array
    {
        return collect(config('newsletter.senders', []))->mapWithKeys(
            function (array $account, string $type) {
                $id = AppSetting::get('newsletter_sender_' . $type . '_id');
                $saved = $id ? NewsletterSenderAccount::where('is_active', true)->find($id) : null;
                return [$type => $saved?->from_address ?? ($account['enabled'] ? $account['address'] : config('mail.from.address'))];
            }
        )->all();
    }
}
