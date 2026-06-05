<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UploadBatch extends Model
{
    protected $fillable = [
        'faculty_id', 'uploaded_by', 'peer_type', 'year',
        'original_filename', 'stored_filename',
        'total_rows', 'valid_rows', 'invalid_rows', 'status', 'uploaded_at',
    ];

    protected $casts = ['uploaded_at' => 'datetime'];

    public function faculty()
    {
        return $this->belongsTo(Faculty::class);
    }

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function peerRecords()
    {
        return $this->hasMany(PeerRecord::class);
    }
}
