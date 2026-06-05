<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('peer_records', function (Blueprint $table) {
            $table->unsignedBigInteger('faculty_id')->nullable()->change();
            $table->unsignedBigInteger('source_faculty_id')->nullable()->change();
            $table->string('first_name')->nullable()->change();
            $table->string('full_name')->nullable()->change();
            $table->string('job_title')->nullable()->change();
            $table->string('institution')->nullable()->change();
            $table->unsignedBigInteger('broad_subject_id')->nullable()->change();
            $table->unsignedBigInteger('specific_subject_id')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('peer_records', function (Blueprint $table) {
            $table->unsignedBigInteger('faculty_id')->nullable(false)->change();
            $table->unsignedBigInteger('source_faculty_id')->nullable(false)->change();
            $table->string('first_name')->nullable(false)->change();
            $table->string('full_name')->nullable(false)->change();
            $table->string('job_title')->nullable(false)->change();
            $table->string('institution')->nullable(false)->change();
            $table->unsignedBigInteger('broad_subject_id')->nullable(false)->change();
            $table->unsignedBigInteger('specific_subject_id')->nullable(false)->change();
        });
    }
};
