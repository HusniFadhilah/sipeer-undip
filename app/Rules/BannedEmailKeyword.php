<?php

namespace App\Rules;

use App\Models\AppSetting;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class BannedEmailKeyword implements ValidationRule
{
    public const SETTING_KEY = 'banned_email_keywords';
    public const DEFAULT_KEYWORDS = 'undip';

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if ($value === null || trim((string) $value) === '') {
            return;
        }

        $matched = self::matchedKeyword((string) $value);

        if ($matched !== null) {
            $fail(__('peer.banned_email_keyword', ['word' => $matched]));
        }
    }

    public static function matchedKeyword(string $email): ?string
    {
        $email = mb_strtolower(trim($email));

        foreach (self::keywords() as $keyword) {
            if ($keyword !== '' && str_contains($email, $keyword)) {
                return $keyword;
            }
        }

        return null;
    }

    /** @return array<int, string> */
    public static function keywords(): array
    {
        $raw = AppSetting::get(self::SETTING_KEY, self::DEFAULT_KEYWORDS) ?? '';

        return collect(explode(',', $raw))
            ->map(fn ($word) => mb_strtolower(trim($word)))
            ->filter(fn ($word) => $word !== '')
            ->values()
            ->all();
    }
}
