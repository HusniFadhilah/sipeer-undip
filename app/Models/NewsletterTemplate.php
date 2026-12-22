<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class NewsletterTemplate extends Model
{
    protected $fillable = [
        'name',
        'blocks',
        'style',
        'is_system',
        'created_by',
    ];

    protected $casts = [
        'blocks' => 'array',
        'style' => 'array',
        'is_system' => 'boolean',
    ];

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderByDesc('is_system')->orderBy('name');
    }
}
