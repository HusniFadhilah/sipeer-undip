<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FacultyDownload extends Model
{
    protected $fillable = [
        'faculty_id', 'title', 'description',
        'original_filename', 'stored_filename',
        'file_size', 'mime_type', 'sort_order', 'is_active', 'uploaded_by',
    ];

    protected $casts = ['is_active' => 'boolean'];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function faculty()
    {
        return $this->belongsTo(Faculty::class);
    }

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function getFormattedSizeAttribute(): string
    {
        $bytes = $this->file_size;
        if ($bytes >= 1048576) return round($bytes / 1048576, 1) . ' MB';
        if ($bytes >= 1024) return round($bytes / 1024, 1) . ' KB';
        return $bytes . ' B';
    }
}
