<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('collection_targets', function (Blueprint $table) {
            $table->string('peer_type', 20)->nullable()->after('faculty_id');
        });

        Schema::table('collection_targets', function (Blueprint $table) {
            $table->dropUnique(['year', 'faculty_id']);
        });

        // Existing rows predate the academic/employer split — turn each one
        // into an academic row and clone it as an employer row so no
        // previously-configured target silently disappears.
        DB::table('collection_targets')->whereNull('peer_type')->orderBy('id')->get()->each(function ($row) {
            DB::table('collection_targets')->insert([
                'year' => $row->year,
                'faculty_id' => $row->faculty_id,
                'peer_type' => 'employer',
                'target_total' => $row->target_total,
                'is_active' => $row->is_active,
                'created_by' => $row->created_by,
                'updated_by' => $row->updated_by,
                'created_at' => $row->created_at,
                'updated_at' => $row->updated_at,
            ]);

            DB::table('collection_targets')->where('id', $row->id)->update(['peer_type' => 'academic']);
        });

        Schema::table('collection_targets', function (Blueprint $table) {
            $table->unique(['year', 'faculty_id', 'peer_type']);
        });
    }

    public function down(): void
    {
        Schema::table('collection_targets', function (Blueprint $table) {
            $table->dropUnique(['year', 'faculty_id', 'peer_type']);
        });

        DB::table('collection_targets')->where('peer_type', 'employer')->delete();

        Schema::table('collection_targets', function (Blueprint $table) {
            $table->unique(['year', 'faculty_id']);
            $table->dropColumn('peer_type');
        });
    }
};
