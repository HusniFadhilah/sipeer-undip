<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('faculty_downloads', function (Blueprint $table) {
            $table->boolean('is_global')->default(false)->after('faculty_id');
        });

        DB::table('faculty_downloads')->whereNull('faculty_id')->update(['is_global' => true]);

        Schema::create('download_faculties', function (Blueprint $table) {
            $table->id();
            $table->foreignId('download_id')->constrained('faculty_downloads')->cascadeOnDelete();
            $table->foreignId('faculty_id')->constrained('faculties')->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['download_id', 'faculty_id']);
        });

        $now = now();
        $rows = DB::table('faculty_downloads')
            ->whereNotNull('faculty_id')
            ->get(['id', 'faculty_id']);

        foreach ($rows as $row) {
            DB::table('download_faculties')->insert([
                'download_id' => $row->id,
                'faculty_id' => $row->faculty_id,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('download_faculties');

        Schema::table('faculty_downloads', function (Blueprint $table) {
            $table->dropColumn('is_global');
        });
    }
};
