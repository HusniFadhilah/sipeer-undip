<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SpecificSubject extends Model
{
    protected $fillable = ['broad_subject_id', 'name', 'sort_order', 'is_active'];
    protected $casts = ['is_active' => 'boolean'];

    public function broadSubject()
    {
        return $this->belongsTo(BroadSubject::class);
    }
}
