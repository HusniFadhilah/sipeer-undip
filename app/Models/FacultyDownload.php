<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FacultyDownload extends Model
{
    protected $fillable = [
        'faculty_id', 'title', 'description',
        'original_filename', 'stored_filename',
        'file_size', 'mime_type', 'sort_order', 'uploaded_by',
    ];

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
