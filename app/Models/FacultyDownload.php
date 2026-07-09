<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FacultyDownload extends Model
{
    protected $fillable = [
        'faculty_id', 'is_global', 'title', 'description',
        'original_filename', 'stored_filename', 'thumbnail_filename',
        'file_size', 'mime_type', 'sort_order', 'is_active', 'uploaded_by',
        'show_as_popup',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_global' => 'boolean',
        'show_as_popup' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeGlobalOnly($query)
    {
        return $query->where('is_global', true);
    }

    public function scopeForFaculty($query, int $facultyId)
    {
        return $query->where(function ($q) use ($facultyId) {
            $q->where('is_global', true)
                ->orWhereHas('faculties', fn($f) => $f->where('faculty_id', $facultyId));
        });
    }

    public function faculty()
    {
        return $this->belongsTo(Faculty::class);
    }

    public function faculties()
    {
        return $this->belongsToMany(Faculty::class, 'download_faculties', 'download_id', 'faculty_id');
    }

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function popupViews()
    {
        return $this->belongsToMany(User::class, 'download_popup_views', 'download_id', 'user_id')
            ->withTimestamps();
    }

    public function getHasThumbnailAttribute(): bool
    {
        return filled($this->thumbnail_filename);
    }

    public function getFormattedSizeAttribute(): string
    {
        $bytes = $this->file_size;
        if ($bytes >= 1048576) return round($bytes / 1048576, 1) . ' MB';
        if ($bytes >= 1024) return round($bytes / 1024, 1) . ' KB';
        return $bytes . ' B';
    }
}
