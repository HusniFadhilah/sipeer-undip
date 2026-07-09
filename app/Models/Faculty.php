<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Faculty extends Model
{
    use HasFactory;

    protected $fillable = [
        'code', 'name', 'pic_name', 'pic_email', 'pic_phone', 'is_active',
    ];

    protected $casts = ['is_active' => 'boolean'];

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function peerRecords()
    {
        return $this->hasMany(PeerRecord::class);
    }

    public function sourcePeerRecords()
    {
        return $this->hasMany(PeerRecord::class, 'source_faculty_id');
    }

    public function downloads()
    {
        return $this->hasMany(FacultyDownload::class);
    }

    public function surveyLinks()
    {
        return $this->belongsToMany(SurveyLink::class, 'survey_link_faculties')->withTimestamps();
    }
}
