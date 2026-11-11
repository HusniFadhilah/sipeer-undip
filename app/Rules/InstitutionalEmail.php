<?php

namespace App\Rules;

use App\Models\AppSetting;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class InstitutionalEmail implements ValidationRule
{
    private bool $required;

    public function __construct(?string $peerType = null)
    {
        $this->required = self::isRequiredFor($peerType);
    }

    public static function isRequiredFor(?string $peerType): bool
    {
        if (!in_array($peerType, ['academic', 'employer'], true)) {
            return true;
        }

        return AppSetting::get('institutional_email_required_' . $peerType, '1') !== '0';
    }

    private const PUBLIC_DOMAINS = [
        'gmail.com',
        'googlemail.com',
        'yahoo.com',
        'ymail.com',
        'rocketmail.com',
        'hotmail.com',
        'outlook.com',
        'live.com',
        'msn.com',
        'icloud.com',
        'me.com',
        'mac.com',
        'aol.com',
        'proton.me',
        'protonmail.com',
        'pm.me',
        'zoho.com',
        'mail.com',
        'gmx.com',
        'gmx.net',
        'yandex.com',
        'yandex.ru',
        'fastmail.com',
        'tutanota.com',
        'tuta.com',
    ];

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if ($value === null || trim((string) $value) === '') {
            return;
        }

        if ($this->required && !self::isInstitutional((string) $value)) {
            $fail(__('peer.institutional_email_required'));
        }
    }

    public static function isInstitutional(string $email): bool
    {
        $domain = self::domainFromEmail($email);

        if ($domain === '') {
            return false;
        }

        foreach (self::PUBLIC_DOMAINS as $publicDomain) {
            if ($domain === $publicDomain || str_ends_with($domain, '.' . $publicDomain)) {
                return false;
            }
        }

        return true;
    }

    public static function domainFromEmail(string $email): string
    {
        $email = trim(strtolower($email));
        $atPos = strrpos($email, '@');

        if ($atPos === false) {
            return '';
        }

        return trim(substr($email, $atPos + 1));
    }
}
