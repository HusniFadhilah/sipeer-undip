<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CollectionTarget extends Model
{
    protected $fillable = ['year', 'target_total', 'is_active', 'created_by', 'updated_by'];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
