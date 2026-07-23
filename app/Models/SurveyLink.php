<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class SurveyLink extends Model
{
    protected $fillable = [
        'peer_type',
        'token',
        'label',
        'survey_title',
        'form_type',
        'visibility_scope',
        'is_active',
        'show_in_faculty_menu',
        'created_by',
        'consent_heading',
        'consent_intro',
        'consent_items',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'show_in_faculty_menu' => 'boolean',
    ];

    public function consentItemsArray(): array
    {
        if (!$this->consent_items) {
            return [];
        }

        return collect(preg_split('/\r\n|\r|\n/', $this->consent_items))
            ->map(fn($line) => trim($line))
            ->filter(fn($line) => $line !== '')
            ->values()
            ->all();
    }

    public static function generateToken(): string
    {
        do {
            $token = Str::random(32);
        } while (static::where('token', $token)->exists());

        return $token;
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function faculties()
    {
        return $this->belongsToMany(Faculty::class, 'survey_link_faculties')->withTimestamps();
    }

    public function scopeVisibleToFaculty(Builder $query, int $facultyId): Builder
    {
        return $query->active()
            ->where('show_in_faculty_menu', true)
            ->where(function (Builder $query) use ($facultyId) {
                $query->where('visibility_scope', 'global')
                    ->orWhereHas('faculties', fn(Builder $facultyQuery) => $facultyQuery->whereKey($facultyId));
            });
    }

    public function restrictsToSelectedFaculties(): bool
    {
        return $this->visibility_scope === 'faculty';
    }
}
