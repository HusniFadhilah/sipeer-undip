<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class SurveyLink extends Model
{
    protected $fillable = ['peer_type', 'token', 'label', 'survey_title', 'form_type', 'is_active', 'created_by'];

    protected $casts = ['is_active' => 'boolean'];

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
}
