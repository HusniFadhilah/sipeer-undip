<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('collection_targets', function (Blueprint $table) {
            $table->unsignedBigInteger('faculty_id')->nullable()->after('year');
        });

        Schema::table('collection_targets', function (Blueprint $table) {
            $table->dropUnique('collection_targets_year_unique');
            $table->unique(['year', 'faculty_id']);
            $table->index('faculty_id');
        });
    }

    public function down(): void
    {
        Schema::table('collection_targets', function (Blueprint $table) {
            $table->dropUnique(['year', 'faculty_id']);
            $table->dropIndex(['faculty_id']);
        });

        Schema::table('collection_targets', function (Blueprint $table) {
            $table->dropColumn('faculty_id');
        });

        Schema::table('collection_targets', function (Blueprint $table) {
            $table->unique('year');
        });
    }
};
