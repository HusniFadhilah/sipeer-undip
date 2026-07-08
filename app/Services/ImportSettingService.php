<?php

namespace App\Services;

use App\Models\AppSetting;

class ImportSettingService
{
    public const KEYS = [
        'internal_academic_excel',
        'internal_academic_multiple',
        'internal_academic_manual',
        'internal_employer_excel',
        'internal_employer_multiple',
        'internal_employer_manual',
        'survey_academic_nomination',
        'survey_academic_self',
        'survey_employer_nomination',
        'survey_employer_self',
    ];

    public static function isEnabled(string $key): bool
    {
        return AppSetting::get($key, '1') === '1';
    }

    public static function setEnabled(string $key, bool $enabled): void
    {
        AppSetting::set($key, $enabled ? '1' : '0');
    }

    public static function all(): array
    {
        return collect(self::KEYS)->mapWithKeys(fn($key) => [$key => self::isEnabled($key)])->all();
    }
}
