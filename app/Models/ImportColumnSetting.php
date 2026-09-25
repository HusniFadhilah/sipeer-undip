<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class ImportColumnSetting extends Model
{
    protected $fillable = [
        'context',
        'column_key',
        'label',
        'is_required',
        'allows_multiple',
        'sort_order',
    ];

    protected $casts = [
        'is_required' => 'boolean',
        'allows_multiple' => 'boolean',
    ];

    public const COLUMNS = [
        'year' => ['label' => 'Year', 'sort_order' => 10],
        'peer_type' => ['label' => 'Peer Type', 'sort_order' => 20],
        'faculty' => ['label' => 'Fakultas', 'sort_order' => 30],
        'title' => ['label' => 'Title', 'sort_order' => 40],
        'first_name' => ['label' => 'First Name', 'sort_order' => 60],
        'last_name' => ['label' => 'Last Name', 'sort_order' => 70],
        'job_title' => ['label' => 'Job Title', 'sort_order' => 80],
        'position' => ['label' => 'Position', 'sort_order' => 85],
        'department' => ['label' => 'Department', 'sort_order' => 90],
        'industry' => ['label' => 'Industry', 'sort_order' => 95],
        'institution' => ['label' => 'Institution', 'sort_order' => 100],
        'company' => ['label' => 'Company', 'sort_order' => 105],
        'country' => ['label' => 'Country', 'sort_order' => 110],
        'territory' => ['label' => 'Territory', 'sort_order' => 120],
        'email' => ['label' => 'Email', 'sort_order' => 130],
        'broad_subject' => ['label' => 'Broad Subject', 'sort_order' => 140],
        'specific_subject' => ['label' => 'Specific Subject', 'sort_order' => 150],
        'phone' => ['label' => 'Phone', 'sort_order' => 160],
        'notes' => ['label' => 'Notes', 'sort_order' => 170],
        'faculty_contact_person' => ['label' => 'Kontak Person Fakultas', 'sort_order' => 180],
    ];

    public const EMPLOYER_ONLY_COLUMNS = ['position', 'industry', 'company'];

    public const ACADEMIC_ONLY_COLUMNS = ['job_title', 'department', 'institution'];

    public const HIDDEN_COLUMNS = ['territory'];

    public const CONTEXTS = [
        'academic_excel' => 'Academic - Import Excel',
        'employer_excel' => 'Employer - Import Excel',
        'academic_internal' => 'Academic - Manual/Create Multiple',
        'employer_internal' => 'Employer - Manual/Create Multiple',
        'academic_survey_nomination' => 'Academic - Survey Nominasikan Orang Lain',
        'academic_survey_self' => 'Academic - Survey Isi Sendiri',
        'employer_survey_nomination' => 'Employer - Survey Nominasikan Orang Lain',
        'employer_survey_self' => 'Employer - Survey Isi Sendiri',
    ];

    public static function seedDefaults(): void
    {
        foreach (array_keys(self::CONTEXTS) as $context) {
            foreach (self::COLUMNS as $key => $meta) {
                self::query()->firstOrCreate(
                    ['context' => $context, 'column_key' => $key],
                    [
                        'label'       => $meta['label'],
                        'sort_order'  => $meta['sort_order'],
                        'is_required' => self::defaultRequired($key),
                        'allows_multiple' => false,
                    ]
                );
            }
        }
    }

    public static function ordered(?string $context = null): Collection
    {
        self::seedDefaults();

        return self::query()
            ->when($context, fn($query) => $query->where('context', $context))
            ->orderBy('context')
            ->orderBy('sort_order')
            ->get();
    }

    public static function requiredMap(?string $context = null): array
    {
        $context ??= 'academic_excel';

        return self::ordered($context)
            ->mapWithKeys(fn(self $setting) => [$setting->column_key => $setting->is_required])
            ->all();
    }

    public static function multipleMap(?string $context = null): array
    {
        $context ??= 'academic_internal';

        return self::ordered($context)
            ->mapWithKeys(fn(self $setting) => [$setting->column_key => $setting->allows_multiple])
            ->all();
    }

    public static function canAllowMultiple(string $key, ?string $context = null): bool
    {
        return in_array($key, ['broad_subject', 'specific_subject'], true)
            && ($context === null || str_ends_with($context, '_internal'));
    }

    public static function groupedByContext(): Collection
    {
        return self::ordered()
            ->groupBy('context')
            ->map(fn(Collection $settings, string $context) => $settings->filter(
                fn(self $setting) => in_array($setting->column_key, self::visibleColumnKeysFor($context), true)
            )->values());
    }

    public static function visibleColumnKeysFor(string $context): array
    {
        $exclude = self::HIDDEN_COLUMNS;
        $exclude = array_merge($exclude, str_starts_with($context, 'employer')
            ? self::ACADEMIC_ONLY_COLUMNS
            : self::EMPLOYER_ONLY_COLUMNS);

        return array_values(array_diff(array_keys(self::COLUMNS), $exclude));
    }

    public static function contextFor(string $peerType, string $method): string
    {
        return "{$peerType}_{$method}";
    }

    public static function defaultRequired(string $key): bool
    {
        return !in_array($key, [
            'territory',
            'phone',
            'notes',
            'faculty_contact_person',
        ], true);
    }
}
