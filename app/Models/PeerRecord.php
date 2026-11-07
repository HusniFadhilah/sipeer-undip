<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class PeerRecord extends Model
{
    public const DATA_SOURCES = [
        'excel_import',
        'survey_nomination',
        'survey_self',
        'web_manual',
        'unknown',
    ];

    protected $fillable = [
        'faculty_id', 'source_faculty_id', 'year', 'peer_type',
        'title', 'first_name', 'last_name', 'full_name',
        'job_title', 'job_title_other', 'department', 'institution',
        'position', 'position_other', 'company', 'industry', 'industry_other',
        'broad_subject_id', 'broad_subject_ids', 'broad_subject_other',
        'specific_subject_id', 'specific_subject_ids', 'specific_subject_other',
        'email', 'country', 'territory', 'phone',
        'status', 'notes', 'faculty_contact_person', 'revision_note',
        'submitter_name', 'submitter_email',
        'upload_batch_id', 'data_source', 'created_by', 'updated_by',
    ];

    protected $casts = [
        'broad_subject_ids' => 'array',
        'specific_subject_ids' => 'array',
    ];

    public function faculty()
    {
        return $this->belongsTo(Faculty::class);
    }

    public function sourceFaculty()
    {
        return $this->belongsTo(Faculty::class, 'source_faculty_id');
    }

    public function broadSubject()
    {
        return $this->belongsTo(BroadSubject::class);
    }

    public function specificSubject()
    {
        return $this->belongsTo(SpecificSubject::class);
    }

    public function uploadBatch()
    {
        return $this->belongsTo(UploadBatch::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function dataSourceLabel(): string
    {
        $source = in_array($this->data_source, self::DATA_SOURCES, true)
            ? $this->data_source
            : 'unknown';

        return __('peer.data_sources.' . $source);
    }

    public function createdByDisplayName(): string
    {
        return $this->createdBy?->name
            ?: $this->submitter_name
            ?: $this->submitter_email
            ?: __('peer.unknown_person');
    }

    public function hasBeenUpdated(): bool
    {
        if (!$this->updated_at || !$this->created_at) {
            return false;
        }

        return !$this->updated_at->equalTo($this->created_at)
            || ($this->updated_by !== null && $this->updated_by != $this->created_by);
    }

    public function updatedByDisplayName(): string
    {
        return $this->updatedBy?->name ?: __('peer.unknown_person');
    }

    public function scopeForFaculty(Builder $query, int $facultyId): Builder
    {
        return $query->where('faculty_id', $facultyId);
    }

    public function scopeOfType(Builder $query, string $type): Builder
    {
        return $query->where('peer_type', $type);
    }

    public function isLocked(): bool
    {
        return $this->status === 'locked';
    }

    public function isEditableByFaculty(): bool
    {
        return in_array($this->status, ['draft', 'submitted', 'need_revision']);
    }

    public function broadSubjectDisplay(string $empty = '-'): string
    {
        return $this->subjectDisplay(BroadSubject::class, $this->broad_subject_ids, $this->broadSubject?->name, $this->broad_subject_other, $empty);
    }

    public function specificSubjectDisplay(string $empty = '-'): string
    {
        return $this->subjectDisplay(SpecificSubject::class, $this->specific_subject_ids, $this->specificSubject?->name, $this->specific_subject_other, $empty);
    }

    private function subjectDisplay(string $modelClass, ?array $ids, ?string $primaryName, ?string $other, string $empty): string
    {
        $names = [];

        if ($ids) {
            $names = $modelClass::query()
                ->whereIn('id', $ids)
                ->orderBy('sort_order')
                ->pluck('name')
                ->all();
        } elseif ($primaryName) {
            $names[] = $primaryName;
        }

        if ($other) {
            $names[] = $other;
        }

        return $names ? implode(', ', $names) : $empty;
    }

    protected static function boot()
    {
        parent::boot();

        static::saving(function ($record) {
            $parts = array_filter([$record->title, $record->first_name, $record->last_name]);
            $record->full_name = implode(' ', $parts);
        });
    }
}
