<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class ImportColumnSetting extends Model
{
    protected $fillable = [
        'column_key',
        'label',
        'is_required',
        'sort_order',
    ];

    protected $casts = [
        'is_required' => 'boolean',
    ];

    public const COLUMNS = [
        'year' => ['label' => 'Year', 'sort_order' => 10],
        'peer_type' => ['label' => 'Peer Type', 'sort_order' => 20],
        'faculty' => ['label' => 'Fakultas', 'sort_order' => 30],
        'title' => ['label' => 'Title', 'sort_order' => 40],
        'first_name' => ['label' => 'First Name', 'sort_order' => 60],
        'last_name' => ['label' => 'Last Name', 'sort_order' => 70],
        'job_title' => ['label' => 'Job Title', 'sort_order' => 80],
        'department' => ['label' => 'Department', 'sort_order' => 90],
        'institution' => ['label' => 'Institution', 'sort_order' => 100],
        'country' => ['label' => 'Country', 'sort_order' => 110],
        'territory' => ['label' => 'Territory', 'sort_order' => 120],
        'email' => ['label' => 'Email', 'sort_order' => 130],
        'broad_subject' => ['label' => 'Broad Subject', 'sort_order' => 140],
        'specific_subject' => ['label' => 'Specific Subject', 'sort_order' => 150],
        'phone' => ['label' => 'Phone', 'sort_order' => 160],
        'notes' => ['label' => 'Notes', 'sort_order' => 170],
        'faculty_contact_person' => ['label' => 'Kontak Person Fakultas', 'sort_order' => 180],
    ];

    public static function seedDefaults(): void
    {
        foreach (self::COLUMNS as $key => $meta) {
            self::query()->updateOrCreate(
                ['column_key' => $key],
                [
                    'label'      => $meta['label'],
                    'sort_order' => $meta['sort_order'],
                    'is_required' => !in_array($key, ['phone', 'notes', 'title', 'last_name', 'department',
                                                       'country', 'territory', 'email', 'faculty_contact_person']),
                ]
            );
        }
    }

    public static function ordered(): Collection
    {
        self::seedDefaults();

        return self::query()
            ->orderBy('sort_order')
            ->get();
    }

    public static function requiredMap(): array
    {
        return self::ordered()
            ->mapWithKeys(fn(self $setting) => [$setting->column_key => $setting->is_required])
            ->all();
    }
}
