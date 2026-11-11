<?php

namespace App\Rules;

use App\Models\AppSetting;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class BannedEmailKeyword implements ValidationRule
{
    public const SETTING_KEY = 'banned_email_keywords';
    public const DEFAULT_KEYWORDS = 'undip';

    private array $bannedKeywords;

    public function __construct(?string $peerType = null)
    {
        $this->bannedKeywords = self::keywords($peerType);
    }

    public static function keywordString(?string $peerType = null): string
    {
        $legacy = AppSetting::get(self::SETTING_KEY, self::DEFAULT_KEYWORDS) ?? '';

        return in_array($peerType, ['academic', 'employer'], true)
            ? AppSetting::get(self::SETTING_KEY . '_' . $peerType, $legacy) ?? ''
            : $legacy;
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if ($value === null || trim((string) $value) === '') {
            return;
        }

        $email = mb_strtolower(trim((string) $value));
        foreach ($this->bannedKeywords as $keyword) {
            if (str_contains($email, $keyword)) {
                $fail(__('peer.banned_email_keyword', ['word' => $keyword]));
                return;
            }
        }
    }

    public static function matchedKeyword(string $email, ?string $peerType = null): ?string
    {
        $email = mb_strtolower(trim($email));

        foreach (self::keywords($peerType) as $keyword) {
            if ($keyword !== '' && str_contains($email, $keyword)) {
                return $keyword;
            }
        }

        return null;
    }

    /** @return array<int, string> */
    public static function keywords(?string $peerType = null): array
    {
        $raw = self::keywordString($peerType);

        return collect(explode(',', $raw))
            ->map(fn ($word) => mb_strtolower(trim($word)))
            ->filter(fn ($word) => $word !== '')
            ->values()
            ->all();
    }
}
