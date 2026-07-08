<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('import_column_settings')
            ->where('column_key', 'email')
            ->update([
                'is_required' => true,
                'updated_at' => now(),
            ]);

        DB::table('peer_records')
            ->where(function ($query): void {
                $query->whereNull('email')
                    ->orWhere('email', '');
            })
            ->orderBy('id')
            ->select(['id', 'first_name', 'last_name', 'full_name', 'peer_type'])
            ->chunkById(200, function ($records): void {
                foreach ($records as $record) {
                    DB::table('peer_records')
                        ->where('id', $record->id)
                        ->update([
                            'email' => $this->fallbackEmailFor($record),
                            'updated_at' => now(),
                        ]);
                }
            });
    }

    public function down(): void
    {
        DB::table('import_column_settings')
            ->where('column_key', 'email')
            ->update([
                'is_required' => false,
                'updated_at' => now(),
            ]);
    }

    private function fallbackEmailFor(object $record): string
    {
        $name = trim((string) ($record->first_name ?? '') . ' ' . (string) ($record->last_name ?? ''));
        $name = $name !== '' ? $name : (string) ($record->full_name ?? '');
        $slug = Str::slug($name, '.');
        $slug = trim($slug, '.');

        if ($slug === '') {
            $slug = $record->peer_type . '.' . $record->id;
        }

        return $slug . '.' . $record->id . '@data.sipeer.undip.ac.id';
    }
};
