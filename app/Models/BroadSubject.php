<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class BroadSubject extends Model
{
    protected $fillable = ['name', 'type', 'sort_order', 'is_active'];
    protected $casts = ['is_active' => 'boolean'];

    public function specificSubjects()
    {
        return $this->hasMany(SpecificSubject::class)->orderBy('sort_order');
    }

    public function activeSpecificSubjects()
    {
        return $this->hasMany(SpecificSubject::class)->where('is_active', true)->orderBy('sort_order');
    }

    public function scopeOfType(Builder $query, string $type): Builder
    {
        return $query->where('type', $type);
    }
}
