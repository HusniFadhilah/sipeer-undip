<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class PeerRecord extends Model
{
    protected $fillable = [
        'faculty_id', 'source_faculty_id', 'year', 'peer_type',
        'title', 'first_name', 'last_name', 'full_name',
        'job_title', 'job_title_other', 'department', 'institution',
        'position', 'position_other', 'company', 'industry', 'industry_other',
        'broad_subject_id', 'broad_subject_other',
        'specific_subject_id', 'specific_subject_other',
        'email', 'country', 'territory', 'phone',
        'status', 'notes', 'faculty_contact_person', 'revision_note',
        'submitter_name', 'submitter_email',
        'upload_batch_id', 'created_by', 'updated_by',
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

    protected static function boot()
    {
        parent::boot();

        static::saving(function ($record) {
            $parts = array_filter([$record->title, $record->first_name, $record->last_name]);
            $record->full_name = implode(' ', $parts);
        });
    }
}
