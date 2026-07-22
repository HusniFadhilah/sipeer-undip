<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CollectionTarget extends Model
{
    protected $fillable = ['year', 'faculty_id', 'peer_type', 'target_total', 'is_active', 'created_by', 'updated_by'];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function faculty()
    {
        return $this->belongsTo(Faculty::class);
    }

    public function scopeGlobal($query)
    {
        return $query->whereNull('faculty_id');
    }

    public function scopeOfType($query, string $peerType)
    {
        return $query->where('peer_type', $peerType);
    }

    /**
     * Global target row and per-faculty override rows for a given year + peer type.
     *
     * @return array{0: ?self, 1: \Illuminate\Support\Collection<int, self>}
     */
    public static function targetMapForYear(int $year, string $peerType): array
    {
        $rows = static::where('year', $year)->where('peer_type', $peerType)->get();

        return [
            $rows->firstWhere('faculty_id', null),
            $rows->whereNotNull('faculty_id')->keyBy('faculty_id'),
        ];
    }
}
