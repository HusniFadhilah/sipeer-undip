<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('faculty_downloads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('faculty_id')->nullable()->constrained()->cascadeOnDelete();
            $table->boolean('is_global')->default(false);
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('original_filename');
            $table->string('stored_filename');
            $table->string('thumbnail_filename')->nullable();
            $table->unsignedBigInteger('file_size')->default(0);
            $table->string('mime_type')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->boolean('show_as_popup')->default(false);
            $table->foreignId('uploaded_by')->constrained('users')->restrictOnDelete();
            $table->timestamps();
        });

        Schema::create('download_faculties', function (Blueprint $table) {
            $table->id();
            $table->foreignId('download_id')->constrained('faculty_downloads')->cascadeOnDelete();
            $table->foreignId('faculty_id')->constrained('faculties')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['download_id', 'faculty_id']);
        });

        Schema::create('download_popup_views', function (Blueprint $table) {
            $table->id();
            $table->foreignId('download_id')->constrained('faculty_downloads')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['download_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('download_popup_views');
        Schema::dropIfExists('download_faculties');
        Schema::dropIfExists('faculty_downloads');
    }
};
